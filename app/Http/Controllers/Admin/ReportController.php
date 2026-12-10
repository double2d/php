<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ImportReceipt;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', now()->format('Y-m-d'));

        $validOrders = Order::where('status', '!=', 'cancelled')
            ->whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate);

        $totalRevenue = (float) (clone $validOrders)->sum('total_amount');
        $ordersCount = (clone $validOrders)->count();

        $dailyRevenue = (clone $validOrders)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders_count, SUM(total_amount) as revenue')
            ->groupBy('day')
            ->orderByDesc('day')
            ->get();

        $totalImportCost = (float) ImportReceipt::whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate)
            ->sum('total_amount');

        $inventoryStats = [
            'total_titles' => Book::count(),
            'total_stock' => (int) Book::sum('stock_quantity'),
            'low_stock' => Book::where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 5)->count(),
            'out_of_stock' => Book::where('stock_quantity', '<=', 0)->count(),
        ];

        $stockBooks = Book::with('category')
            ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', '!=', 'cancelled'))], 'quantity')
            ->withSum('importReceiptDetails as imported_qty', 'quantity')
            ->orderBy('stock_quantity')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'fromDate',
            'toDate',
            'totalRevenue',
            'ordersCount',
            'dailyRevenue',
            'totalImportCost',
            'inventoryStats',
            'stockBooks'
        ));
    }

    public function exportCsv(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', now()->format('Y-m-d'));

        $rows = Order::where('status', '!=', 'cancelled')
            ->whereDate('created_at', '>=', $fromDate)
            ->whereDate('created_at', '<=', $toDate)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders_count, SUM(total_amount) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="revenue_' . $fromDate . '_to_' . $toDate . '.csv"',
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Ngày', 'Số đơn hợp lệ', 'Doanh thu (VNĐ)']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->day, $r->orders_count, $r->revenue]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
