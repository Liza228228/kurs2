<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\StockIngredient;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Показать страницу отчетов
     */
    public function index(): View
    {
        return view('admin.reports.index');
    }

    /**
     * Отчет по заказам
     */
    public function orders(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = Carbon::parse($request->date_from)->setTimezone('Asia/Irkutsk')->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->setTimezone('Asia/Irkutsk')->endOfDay();
        
        // Устанавливаем часовой пояс для всех дат
        Carbon::setLocale('ru');

        // Получаем заказы за период
        $orders = Order::with(['user', 'items.product'])
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->orderBy('order_date', 'desc')
            ->get();

        // Статистика
        $stats = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'completed_orders' => $orders->where('status', 'Готов к выдаче')->count(),
            'cancelled_orders' => $orders->where('status', 'Отменён')->count(),
        ];
        
        // Форматируем телефоны пользователей
        foreach ($orders as $order) {
            if ($order->user && $order->user->phone) {
                $phone = preg_replace('/\D/', '', $order->user->phone);
                if (strlen($phone) == 11 && $phone[0] == '7') {
                    $order->user->formatted_phone = '+7 (' . substr($phone, 1, 3) . ') ' . substr($phone, 4, 3) . '-' . substr($phone, 7, 2) . '-' . substr($phone, 9, 2);
                } elseif (strlen($phone) == 10) {
                    $order->user->formatted_phone = '+7 (' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6, 2) . '-' . substr($phone, 8, 2);
                } else {
                    $order->user->formatted_phone = $order->user->phone;
                }
            }
        }

        $pdf = PDF::loadView('admin.reports.orders-pdf', [
            'orders' => $orders,
            'stats' => $stats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('отчет-заказы-' . now()->setTimezone('Asia/Irkutsk')->format('Y-m-d') . '.pdf');
    }

    /**
     * Финансовый отчет
     */
    public function finance(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = Carbon::parse($request->date_from)->setTimezone('Asia/Irkutsk')->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->setTimezone('Asia/Irkutsk')->endOfDay();
        
        // Устанавливаем часовой пояс для всех дат
        Carbon::setLocale('ru');

        // Общая выручка
        $totalRevenue = Order::whereBetween('order_date', [$dateFrom, $dateTo])
            ->whereIn('status', ['Готов к выдаче', 'В процессе'])
            ->sum('total_amount');

        // Выручка по дням
        $revenueByDay = Order::whereBetween('order_date', [$dateFrom, $dateTo])
            ->whereIn('status', ['Готов к выдаче', 'В процессе'])
            ->select(DB::raw('DATE(order_date) as date'), DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders_count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $stats = [
            'total_revenue' => $totalRevenue,
            'total_orders' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->count(),
            'completed_revenue' => Order::whereBetween('order_date', [$dateFrom, $dateTo])
                ->where('status', 'Готов к выдаче')
                ->sum('total_amount'),
        ];

        $pdf = PDF::loadView('admin.reports.finance-pdf', [
            'stats' => $stats,
            'revenueByDay' => $revenueByDay,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('финансовый-отчет-' . now()->setTimezone('Asia/Irkutsk')->format('Y-m-d') . '.pdf');
    }

    /**
     * Отчет по складу
     */
    public function warehouse(Request $request)
    {
        // Получаем все склады с ингредиентами
        $warehouses = Warehouse::with(['stockIngredients.ingredient.unit'])
            ->orderBy('name')
            ->get();

        // Статистика
        $totalWarehouses = $warehouses->count();
        $totalIngredients = 0;
        $totalQuantity = 0;
        $expiringSoon = 0;
        $lowStock = 0;

        foreach ($warehouses as $warehouse) {
            foreach ($warehouse->stockIngredients as $stock) {
                $totalIngredients++;
                $totalQuantity += $stock->quantity;
                
                // Ингредиенты с истекающим сроком годности (в течение 7 дней)
                if ($stock->expiration_date && Carbon::parse($stock->expiration_date)->diffInDays(now()) <= 7) {
                    $expiringSoon++;
                }
                
                // Ингредиенты с низким запасом (меньше минимального)
                if ($stock->ingredient && $stock->quantity < $stock->ingredient->min_quantity) {
                    $lowStock++;
                }
            }
        }

        $stats = [
            'total_warehouses' => $totalWarehouses,
            'total_ingredients' => $totalIngredients,
            'total_quantity' => $totalQuantity,
            'expiring_soon' => $expiringSoon,
            'low_stock' => $lowStock,
        ];

        $pdf = PDF::loadView('admin.reports.warehouse-pdf', [
            'warehouses' => $warehouses,
            'stats' => $stats,
        ]);

        return $pdf->download('отчет-склад-' . now()->setTimezone('Asia/Irkutsk')->format('Y-m-d') . '.pdf');
    }

    /**
     * Отчет по статистике продукции
     */
    public function products(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = Carbon::parse($request->date_from)->setTimezone('Asia/Irkutsk')->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->setTimezone('Asia/Irkutsk')->endOfDay();
        
        // Устанавливаем часовой пояс для всех дат
        Carbon::setLocale('ru');

        // Статистика по продукции
        $productStats = DB::table('order_items')
            ->join('orders', 'order_items.idOrder', '=', 'orders.id')
            ->join('products', 'order_items.idProduct', '=', 'products.id')
            ->leftJoin('categories', 'products.idCategory', '=', 'categories.id')
            ->whereBetween('orders.order_date', [$dateFrom, $dateTo])
            ->whereIn('orders.status', ['Готов к выдаче', 'В процессе'])
            ->select(
                'products.id',
                'products.name_product',
                'categories.name_category',
                DB::raw('SUM(order_items.quantity) as total_ordered'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue'),
                DB::raw('COUNT(DISTINCT orders.id) as orders_count')
            )
            ->groupBy('products.id', 'products.name_product', 'categories.name_category')
            ->orderBy('total_ordered', 'desc')
            ->get();

        // Топ продукции
        $topProducts = $productStats->take(10);

        $stats = [
            'total_products' => $productStats->count(),
            'total_ordered' => $productStats->sum('total_ordered'),
            'total_revenue' => $productStats->sum('total_revenue'),
        ];

        $pdf = PDF::loadView('admin.reports.products-pdf', [
            'productStats' => $productStats,
            'topProducts' => $topProducts,
            'stats' => $stats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('отчет-продукция-' . now()->setTimezone('Asia/Irkutsk')->format('Y-m-d') . '.pdf');
    }
}

