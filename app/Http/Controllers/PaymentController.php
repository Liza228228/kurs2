<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use YooKassa\Client;
use YooKassa\Model\Payment\PaymentStatus;
use YooKassa\Model\CurrencyCode;

class PaymentController extends Controller
{
    /**
     * Создание платежа через ЮKassa
     */
    public function create(Request $request)
    {
        // Валидация выбранных товаров
        $request->validate([
            'selected_items' => 'required|array|min:1',
            'selected_items.*' => 'exists:cart_items,id',
        ]);

        // Получаем корзину пользователя
        $cart = Cart::getOrCreateCart();
        
        // Получаем выбранные товары из корзины пользователя
        $selectedCartItems = CartItem::whereIn('id', $request->selected_items)
            ->where('idCart', $cart->id)
            ->with('product')
            ->get();

        if ($selectedCartItems->isEmpty()) {
            return redirect()->route('cart.checkout')->with('error', 'Не выбраны товары для заказа');
        }

        // Проверяем наличие товаров на складе
        foreach ($selectedCartItems as $item) {
            if ($item->quantity > $item->product->quantity) {
                return redirect()->route('cart.checkout')->with('error', 
                    'Недостаточно товара "' . $item->product->name_product . '" на складе. Доступно: ' . $item->product->quantity);
            }
        }

        // Вычисляем итоговую сумму
        $totalAmount = $selectedCartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        // Проверяем, что сумма больше нуля
        if ($totalAmount <= 0) {
            return redirect()->route('cart.checkout')->with('error', 'Сумма заказа должна быть больше нуля');
        }

        // Проверяем минимальную сумму (минимум 1 рубль для ЮKassa)
        if ($totalAmount < 1.00) {
            return redirect()->route('cart.checkout')->with('error', 'Минимальная сумма заказа: 1 рубль');
        }

        try {
            // Создаем заказ в БД (со статусом "Создан", оплата будет после подтверждения)
            DB::beginTransaction();

            $order = Order::create([
                'idUser' => Auth::id(),
                'order_date' => now(),
                'total_amount' => $totalAmount,
                'status' => 'Создан',
            ]);

            // Сохраняем данные о выбранных товарах в кэше для использования после оплаты
            $cartItemsData = [];
            foreach ($selectedCartItems as $cartItem) {
                $cartItemsData[] = [
                    'cart_item_id' => $cartItem->id,
                    'product_id' => $cartItem->idProduct,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                ];
            }
            
            // Сохраняем в кэше на 24 часа
            Cache::put('pending_order_' . $order->id, $cartItemsData, now()->addHours(24));

            DB::commit();

            // Инициализируем клиент ЮKassa
            $client = new Client();
            $client->setAuth(
                config('yookassa.shop_id'),
                config('yookassa.secret_key')
            );


            // Создаем платеж через ЮKassa
            $idempotenceKey = uniqid('', true);
            
            $payment = $client->createPayment([
                'amount' => [
                    'value' => number_format($totalAmount, 2, '.', ''),
                    'currency' => CurrencyCode::RUB,
                ],
                'confirmation' => [
                    'type' => 'redirect',
                    'return_url' => url('/payment/success?order_id=' . $order->id),
                ],
                'capture' => true,
                'description' => 'Заказ #' . $order->id,
                'metadata' => [
                    'order_id' => $order->id,
                    'user_id' => Auth::id(),
                ],
            ], $idempotenceKey);

            // Перенаправляем пользователя на страницу оплаты ЮKassa
            return redirect()->away($payment->getConfirmation()->getConfirmationUrl());

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Payment creation error: ' . $e->getMessage());
            return redirect()->route('cart.checkout')->with('error', 'Ошибка при создании платежа. Попробуйте позже.');
        }
    }

    /**
     * Обработка успешной оплаты (возврат пользователя после оплаты)
     */
    public function success(Request $request)
    {
        $orderId = $request->input('order_id');
        
        if (!$orderId) {
            return redirect()->route('cart.index')->with('info', 'Спасибо за заказ! Мы обрабатываем ваш платеж.');
        }

        $order = Order::find($orderId);
        
        if ($order && $order->status === 'Принят') {
            return redirect()->route('cart.index')->with('success', 
                'Заказ #' . $order->id . ' успешно оплачен! Итоговая сумма: ' . number_format($order->total_amount, 0, '.', ' ') . ' ₽');
        }
        
        return view('payment.success', compact('order'));
    }

    /**
     * Обработка webhook от ЮKassa
     */
    public function webhook(Request $request)
    {
        try {
            $requestBody = json_decode(file_get_contents('php://input'), true);

            if (!isset($requestBody['event']) || $requestBody['event'] !== 'payment.succeeded') {
                return response()->json(['status' => 'ok']);
            }

            $paymentId = $requestBody['object']['id'] ?? null;
            if (!$paymentId) {
                return response()->json(['status' => 'error'], 400);
            }

            $client = new Client();
            $client->setAuth(
                config('yookassa.shop_id'),
                config('yookassa.secret_key')
            );
            $payment = $client->getPaymentInfo($paymentId);
            $orderId = $payment->getMetadata()->offsetGet('order_id');

            if ($orderId && $payment->getStatus() === PaymentStatus::SUCCEEDED) {
                $order = Order::find($orderId);
                
                if ($order && $order->status === 'Создан') {
                    DB::beginTransaction();

                    try {
                        $pendingData = Cache::get('pending_order_' . $order->id);

                        if ($pendingData) {
                            foreach ($pendingData as $itemData) {
                                OrderItem::create([
                                    'idOrder' => $order->id,
                                    'idProduct' => $itemData['product_id'],
                                    'quantity' => $itemData['quantity'],
                                    'price' => $itemData['price'],
                                ]);

                                Product::find($itemData['product_id'])->decrement('quantity', $itemData['quantity']);
                                CartItem::find($itemData['cart_item_id'])->delete();
                            }

                            $order->update(['status' => 'Принят']);
                            Cache::forget('pending_order_' . $order->id);
                            DB::commit();
                        } else {
                            DB::rollBack();
                        }
                    } catch (\Exception $e) {
                        DB::rollBack();
                        throw $e;
                    }
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            \Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
}
