<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'idUser',
    ];

    /**
     * Получить пользователя корзины
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'idUser');
    }

    /**
     * Получить элементы корзины
     */
    public function items()
    {
        return $this->hasMany(CartItem::class, 'idCart');
    }

    /**
     * Получить или создать корзину для текущего пользователя/сессии
     */
    public static function getOrCreateCart()
    {
        if (auth()->check()) {
            // Для авторизованных пользователей
            $user = auth()->user();
            
            if (!$user || !$user->id) {
                // Если пользователь не найден, используем сессию
                $sessionId = session()->getId();
                $cart = self::where('session_id', $sessionId)->first();
                if (!$cart) {
                    $cart = self::create(['session_id' => $sessionId]);
                }
                return $cart;
            }
            
            // Проверяем, что пользователь существует в базе данных
            if (!User::where('id', $user->id)->exists()) {
                // Если пользователь не существует в БД, используем сессию
                $sessionId = session()->getId();
                $cart = self::where('session_id', $sessionId)->first();
                if (!$cart) {
                    $cart = self::create(['session_id' => $sessionId]);
                }
                return $cart;
            }
            
            $cart = self::where('idUser', $user->id)->first();
            if (!$cart) {
                try {
                    $cart = self::create(['idUser' => $user->id]);
                } catch (\Exception $e) {
                    // Если не удалось создать с idUser, используем сессию
                    \Log::error('Ошибка создания корзины для пользователя: ' . $e->getMessage());
                    $sessionId = session()->getId();
                    $cart = self::where('session_id', $sessionId)->first();
                    if (!$cart) {
                        $cart = self::create(['session_id' => $sessionId]);
                    }
                }
            }
        } else {
            // Для неавторизованных пользователей используем сессию
            $sessionId = session()->getId();
            $cart = self::where('session_id', $sessionId)->first();
            if (!$cart) {
                $cart = self::create(['session_id' => $sessionId]);
            }
        }
        return $cart;
    }

    /**
     * Получить количество товаров в корзине без создания корзины
     */
    public static function getCartCount()
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user && $user->id) {
                $cart = self::where('idUser', $user->id)->first();
            } else {
                $sessionId = session()->getId();
                $cart = self::where('session_id', $sessionId)->first();
            }
        } else {
            $sessionId = session()->getId();
            $cart = self::where('session_id', $sessionId)->first();
        }
        
        if (!$cart) {
            return 0;
        }
        
        return $cart->items()->sum('quantity');
    }
}

