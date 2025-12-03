<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{

    /**
     * Добавить товар в корзину
     */
    public function add(Request $request, Product $product)
    {
        // Запрещаем администраторам и менеджерам добавлять товары в корзину
        if (Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 3)) {
            return redirect()->back()->with('error', 'Администраторы и менеджеры не могут добавлять товары в корзину');
        }

        // Проверяем доступность товара
        if (!$product->available || $product->quantity <= 0) {
            return redirect()->back()->with('error', 'Товар недоступен для заказа');
        }

        // Получаем или создаем корзину
        $cart = Cart::getOrCreateCart();

        // Проверяем, есть ли уже этот товар в корзине
        $cartItem = CartItem::where('idCart', $cart->id)
            ->where('idProduct', $product->id)
            ->first();

        $quantity = $request->input('quantity', 1);

        if ($cartItem) {
            // Если товар уже есть, увеличиваем количество
            $newQuantity = $cartItem->quantity + $quantity;
            
            // Проверяем, не превышает ли количество доступное
            if ($newQuantity > $product->quantity) {
                return redirect()->back()->with('error', 'Недостаточно товара на складе. Доступно: ' . $product->quantity);
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->price = $product->price; // Обновляем цену на случай изменения
            $cartItem->save();
        } else {
            // Если товара нет, создаем новый элемент
            if ($quantity > $product->quantity) {
                return redirect()->back()->with('error', 'Недостаточно товара на складе. Доступно: ' . $product->quantity);
            }

            CartItem::create([
                'idCart' => $cart->id,
                'idProduct' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
        }

        return redirect()->back()->with('success', 'Товар добавлен в корзину');
    }

    /**
     * Удалить товар из корзины
     */
    public function remove(CartItem $cartItem)
    {
        // Проверяем, что товар принадлежит текущей корзине
        $cart = Cart::getOrCreateCart();
        if ($cartItem->idCart !== $cart->id) {
            return redirect()->route('cart.index')->with('error', 'Товар не найден в вашей корзине');
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Товар удален из корзины');
    }

    /**
     * Обновить количество товара в корзине
     */
    public function update(Request $request, CartItem $cartItem)
    {
        // Проверяем, что товар принадлежит текущей корзине
        $cart = Cart::getOrCreateCart();
        if ($cartItem->idCart !== $cart->id) {
            return redirect()->route('cart.index')->with('error', 'Товар не найден в вашей корзине');
        }

        $quantity = $request->input('quantity', 1);

        if ($quantity <= 0) {
            return redirect()->route('cart.index')->with('error', 'Количество должно быть больше нуля');
        }

        $product = $cartItem->product;
        
        if ($quantity > $product->quantity) {
            return redirect()->route('cart.index')->with('error', 'Недостаточно товара на складе. Доступно: ' . $product->quantity);
        }

        $cartItem->quantity = $quantity;
        $cartItem->price = $product->price; // Обновляем цену
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Количество обновлено');
    }

    /**
     * Показать корзину
     */
    public function index()
    {
        // Запрещаем администраторам и менеджерам просматривать корзину
        if (Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 3)) {
            return redirect()->route('catalog.index')->with('error', 'Администраторы и менеджеры не могут использовать корзину');
        }

        $cart = Cart::getOrCreateCart();
        $items = $cart->items()->with('product.images')->get();
        
        $total = $items->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        return view('cart.index', compact('items', 'total'));
    }

    /**
     * Получить количество товаров в корзине (для AJAX)
     */
    public function count(): JsonResponse
    {
        $cart = Cart::getOrCreateCart();
        $totalItems = $cart->items()->sum('quantity');

        return response()->json([
            'count' => $totalItems
        ]);
    }

    /**
     * Показать страницу оформления заказа
     */
    public function checkout()
    {
        // Запрещаем администраторам и менеджерам оформлять заказы
        if (Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 3)) {
            return redirect()->route('catalog.index')->with('error', 'Администраторы и менеджеры не могут оформлять заказы');
        }

        $cart = Cart::getOrCreateCart();
        $items = $cart->items()->with('product.images')->get();
        
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Ваша корзина пуста');
        }

        $total = $items->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        return view('cart.checkout', compact('items', 'total'));
    }

}

