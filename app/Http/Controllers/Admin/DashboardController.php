<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = (float) Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalBooks = Book::count();
        $totalCustomers = User::where('is_admin', false)->count();

        $lowStockBooks = Book::with('category')
            ->where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity')
            ->take(10)
            ->get();

        // Doanh thu 14 ngày gần nhất
        $startDate = now()->subDays(13)->startOfDay();
        $dailyRows = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as day, SUM(total_amount) as revenue')
            ->groupBy('day')
            ->pluck('revenue', 'day');

        $chartLabels = [];
        $chartData = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d/m');
            $chartData[] = (float) ($dailyRows[$key] ?? 0);
        }

        $topBooks = Book::withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', '!=', 'cancelled'))], 'quantity')
            ->orderByDesc('sold_qty')
            ->take(5)
            ->get();

        $topCustomers = User::where('is_admin', false)
            ->withCount(['orders as valid_orders_count' => fn ($q) => $q->where('status', '!=', 'cancelled')])
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total_amount')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        $latestOrders = Order::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalBooks',
            'totalCustomers',
            'lowStockBooks',
            'chartLabels',
            'chartData',
            'topBooks',
            'topCustomers',
            'latestOrders'
        ));
    }
}
