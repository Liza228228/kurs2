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
        ], [
            'selected_items.required' => 'Необходимо выбрать хотя бы один товар для заказа.',
            'selected_items.array' => 'Выбранные товары должны быть в виде массива.',
            'selected_items.min' => 'Необходимо выбрать хотя бы один товар для заказа.',
            'selected_items.*.exists' => 'Один из выбранных товаров не найден в корзине.',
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

            // Сохраняем payment_id в кэше для проверки статуса
            $paymentId = $payment->getId();
            Cache::put('payment_id_' . $order->id, $paymentId, now()->addHours(24));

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
            // Удаляем товары из корзины, которые были в этом заказе
            try {
                $cart = Cart::getOrCreateCart();
                
                // Пытаемся получить данные из кэша (если еще есть)
                $pendingData = Cache::get('pending_order_' . $order->id);
                
                if ($pendingData) {
                    // Удаляем товары из корзины по точным ID из кэша
                    foreach ($pendingData as $itemData) {
                        $cartItem = CartItem::where('id', $itemData['cart_item_id'])
                            ->where('idCart', $cart->id)
                            ->first();
                        if ($cartItem) {
                            $cartItem->delete();
                        }
                    }
                    Cache::forget('pending_order_' . $order->id);
                } else {
                    // Если кэш уже очищен, удаляем по данным из OrderItem
                    $orderItems = OrderItem::where('idOrder', $order->id)->get();
                    
                    foreach ($orderItems as $orderItem) {
                        // Находим товары в корзине по продукту и удаляем нужное количество
                        $cartItems = CartItem::where('idCart', $cart->id)
                            ->where('idProduct', $orderItem->idProduct)
                            ->orderBy('id')
                            ->get();
                        
                        $remainingQuantity = $orderItem->quantity;
                        
                        foreach ($cartItems as $cartItem) {
                            if ($remainingQuantity <= 0) {
                                break;
                            }
                            
                            if ($cartItem->quantity <= $remainingQuantity) {
                                $remainingQuantity -= $cartItem->quantity;
                                $cartItem->delete();
                            } else {
                                $cartItem->decrement('quantity', $remainingQuantity);
                                $remainingQuantity = 0;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error removing items from cart after payment: ' . $e->getMessage());
            }
            
            return redirect()->route('cart.index')->with('success', 
                'Заказ #' . $order->id . ' успешно оплачен! Итоговая сумма: ' . number_format($order->total_amount, 0, '.', ' ') . ' ₽');
        }
        
        // Если заказ еще не обработан, проверяем статус платежа и обрабатываем
        if ($order && $order->status === 'Создан') {
            try {
                $pendingData = Cache::get('pending_order_' . $order->id);
                $paymentId = Cache::get('payment_id_' . $order->id);
                
                if ($pendingData && $paymentId) {
                    // Проверяем статус платежа через API ЮKassa
                    try {
                        $client = new Client();
                        $client->setAuth(
                            config('yookassa.shop_id'),
                            config('yookassa.secret_key')
                        );
                        
                        $payment = $client->getPaymentInfo($paymentId);
                        
                        // Если платеж успешен, обрабатываем заказ
                        if ($payment->getStatus() === PaymentStatus::SUCCEEDED) {
                            DB::beginTransaction();
                            
                            try {
                                // Проверяем, не созданы ли уже order_items
                                $existingOrderItems = OrderItem::where('idOrder', $order->id)->count();
                                
                                if ($existingOrderItems === 0) {
                                    // Создаем записи в order_items для каждого товара
                                    foreach ($pendingData as $itemData) {
                                        OrderItem::create([
                                            'idOrder' => $order->id,
                                            'idProduct' => $itemData['product_id'],
                                            'quantity' => $itemData['quantity'],
                                            'price' => $itemData['price'],
                                        ]);

                                        // Уменьшаем количество товара на складе
                                        $product = Product::find($itemData['product_id']);
                                        if ($product) {
                                            $product->decrement('quantity', $itemData['quantity']);
                                        }

                                        // Удаляем товар из корзины пользователя
                                        $cart = Cart::getOrCreateCart();
                                        $cartItem = CartItem::where('id', $itemData['cart_item_id'])
                                            ->where('idCart', $cart->id)
                                            ->first();
                                        if ($cartItem) {
                                            $cartItem->delete();
                                        }
                                    }
                                }

                                // Обновляем статус заказа на "Принят"
                                $order->update(['status' => 'Принят']);
                                
                                // Очищаем кэш
                                Cache::forget('pending_order_' . $order->id);
                                Cache::forget('payment_id_' . $order->id);
                                
                                DB::commit();
                                
                                // Перенаправляем с сообщением об успехе
                                return redirect()->route('cart.index')->with('success', 
                                    'Заказ #' . $order->id . ' успешно оплачен! Итоговая сумма: ' . number_format($order->total_amount, 0, '.', ' ') . ' ₽');
                            } catch (\Exception $e) {
                                DB::rollBack();
                                \Log::error('Error processing order in success: ' . $e->getMessage());
                                throw $e;
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::error('Error checking payment status in success: ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error in success method: ' . $e->getMessage());
            }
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
                            // Создаем записи в order_items для каждого товара
                            foreach ($pendingData as $itemData) {
                                // Создаем OrderItem
                                OrderItem::create([
                                    'idOrder' => $order->id,
                                    'idProduct' => $itemData['product_id'],
                                    'quantity' => $itemData['quantity'],
                                    'price' => $itemData['price'],
                                ]);

                                // Уменьшаем количество товара на складе
                                $product = Product::find($itemData['product_id']);
                                if ($product) {
                                    $product->decrement('quantity', $itemData['quantity']);
                                }

                                // Удаляем товар из корзины пользователя
                                $cartItem = CartItem::find($itemData['cart_item_id']);
                                if ($cartItem) {
                                    $cartItem->delete();
                                }
                            }

                            // Обновляем статус заказа на "Принят"
                            $order->update(['status' => 'Принят']);
                            
                            // Очищаем кэш
                            Cache::forget('pending_order_' . $order->id);
                            Cache::forget('payment_id_' . $order->id);
                            
                            DB::commit();
                        } else {
                            \Log::warning('Pending order data not found for order: ' . $orderId);
                            DB::rollBack();
                        }
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error('Webhook transaction error: ' . $e->getMessage());
                        throw $e;
                    }
                } else {
                    \Log::info('Order already processed or not found. Order ID: ' . $orderId . ', Status: ' . ($order ? $order->status : 'not found'));
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            \Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
}
