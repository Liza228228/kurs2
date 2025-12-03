<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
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

        $dateFrom = Carbon::parse($request->date_from)->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->endOfDay();

        // Получаем заказы за период
        $orders = Order::with(['user', 'items.product'])
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->orderBy('order_date', 'desc')
            ->get();

        // Статистика
        $stats = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'completed_orders' => $orders->where('status', 'завершен')->count(),
            'cancelled_orders' => $orders->where('status', 'отменен')->count(),
            'average_order' => $orders->count() > 0 ? $orders->avg('total_amount') : 0,
        ];

        $pdf = PDF::loadView('admin.reports.orders-pdf', [
            'orders' => $orders,
            'stats' => $stats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('отчет-заказы-' . now()->format('Y-m-d') . '.pdf');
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

        $dateFrom = Carbon::parse($request->date_from)->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->endOfDay();

        // Общая выручка
        $totalRevenue = Order::whereBetween('order_date', [$dateFrom, $dateTo])
            ->whereIn('status', ['завершен', 'доставляется'])
            ->sum('total_amount');

        // Выручка по дням
        $revenueByDay = Order::whereBetween('order_date', [$dateFrom, $dateTo])
            ->whereIn('status', ['завершен', 'доставляется'])
            ->select(DB::raw('DATE(order_date) as date'), DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders_count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Статус заказов
        $ordersByStatus = Order::whereBetween('order_date', [$dateFrom, $dateTo])
            ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('status')
            ->get();

        // Топ товаров по продажам
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.idOrder', '=', 'orders.id')
            ->join('products', 'order_items.idProduct', '=', 'products.id')
            ->whereBetween('orders.order_date', [$dateFrom, $dateTo])
            ->whereIn('orders.status', ['завершен', 'доставляется'])
            ->select(
                'products.name_product',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('products.id', 'products.name_product')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();

        $stats = [
            'total_revenue' => $totalRevenue,
            'total_orders' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->count(),
            'completed_revenue' => Order::whereBetween('order_date', [$dateFrom, $dateTo])
                ->where('status', 'завершен')
                ->sum('total_amount'),
            'average_order' => Order::whereBetween('order_date', [$dateFrom, $dateTo])
                ->whereIn('status', ['завершен', 'доставляется'])
                ->avg('total_amount'),
        ];

        $pdf = PDF::loadView('admin.reports.finance-pdf', [
            'stats' => $stats,
            'revenueByDay' => $revenueByDay,
            'ordersByStatus' => $ordersByStatus,
            'topProducts' => $topProducts,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('финансовый-отчет-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Отчет по товарам
     */
    public function products(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = Carbon::parse($request->date_from)->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->endOfDay();

        // Продажи товаров за период
        $productSales = DB::table('order_items')
            ->join('orders', 'order_items.idOrder', '=', 'orders.id')
            ->join('products', 'order_items.idProduct', '=', 'products.id')
            ->leftJoin('categories', 'products.idCategory', '=', 'categories.id')
            ->whereBetween('orders.order_date', [$dateFrom, $dateTo])
            ->whereIn('orders.status', ['завершен', 'доставляется'])
            ->select(
                'products.name_product',
                'categories.name_category',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue'),
                DB::raw('AVG(order_items.price) as avg_price')
            )
            ->groupBy('products.id', 'products.name_product', 'categories.name_category')
            ->orderBy('total_revenue', 'desc')
            ->get();

        $stats = [
            'total_products_sold' => $productSales->sum('total_sold'),
            'total_revenue' => $productSales->sum('total_revenue'),
            'unique_products' => $productSales->count(),
            'average_product_revenue' => $productSales->count() > 0 ? $productSales->avg('total_revenue') : 0,
        ];

        $pdf = PDF::loadView('admin.reports.products-pdf', [
            'productSales' => $productSales,
            'stats' => $stats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('отчет-товары-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Отчет по клиентам
     */
    public function customers(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $dateFrom = Carbon::parse($request->date_from)->startOfDay();
        $dateTo = Carbon::parse($request->date_to)->endOfDay();

        // Статистика по клиентам
        $customerStats = DB::table('orders')
            ->join('users', 'orders.idUser', '=', 'users.id')
            ->whereBetween('orders.order_date', [$dateFrom, $dateTo])
            ->select(
                'users.id',
                'users.first_name',
                'users.last_name',
                'users.phone',
                DB::raw('COUNT(orders.id) as orders_count'),
                DB::raw('SUM(orders.total_amount) as total_spent'),
                DB::raw('AVG(orders.total_amount) as avg_order'),
                DB::raw('MAX(orders.order_date) as last_order_date')
            )
            ->groupBy('users.id', 'users.first_name', 'users.last_name', 'users.phone')
            ->orderBy('total_spent', 'desc')
            ->get();

        $stats = [
            'total_customers' => $customerStats->count(),
            'total_orders' => $customerStats->sum('orders_count'),
            'total_revenue' => $customerStats->sum('total_spent'),
            'average_customer_value' => $customerStats->count() > 0 ? $customerStats->avg('total_spent') : 0,
        ];

        $pdf = PDF::loadView('admin.reports.customers-pdf', [
            'customerStats' => $customerStats,
            'stats' => $stats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);

        return $pdf->download('отчет-клиенты-' . now()->format('Y-m-d') . '.pdf');
    }
}

