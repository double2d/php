<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private const ALLOWED_TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function index(Request $request)
    {
        $orders = $this->filteredQuery($request)->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.book', 'user']);
        $nextStatuses = self::ALLOWED_TRANSITIONS[$order->status] ?? [];
        return view('admin.orders.show', compact('order', 'nextStatuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,shipping,completed,cancelled'],
        ]);

        $newStatus = $validated['status'];
        $allowed = self::ALLOWED_TRANSITIONS[$order->status] ?? [];

        if (! in_array($newStatus, $allowed, true)) {
            return back()->with('error', "Không thể chuyển trạng thái từ \"{$order->status}\" sang \"{$newStatus}\".");
        }

        DB::transaction(function () use ($order, $newStatus) {
            if ($newStatus === 'cancelled') {
                $order->load('items');
                foreach ($order->items as $item) {
                    Book::where('id', $item->book_id)->increment('stock_quantity', $item->quantity);
                }
            }
            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', "Đã cập nhật trạng thái đơn {$order->order_code} sang \"{$newStatus}\".");
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:unpaid,paid'],
        ]);

        $order->update(['payment_status' => $validated['payment_status']]);

        return back()->with('success', "Đã cập nhật trạng thái thanh toán đơn {$order->order_code}.");
    }

    public function exportCsv(Request $request)
    {
        $orders = $this->filteredQuery($request)->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="orders_' . now()->format('Ymd') . '.csv"',
        ];

        return response()->stream(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Mã đơn', 'Khách hàng', 'SĐT', 'Email', 'Tổng tiền', 'PT thanh toán', 'TT thanh toán', 'Trạng thái', 'Ngày đặt']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_code,
                    $o->customer_name,
                    $o->customer_phone,
                    $o->customer_email,
                    $o->total_amount,
                    $o->payment_method,
                    $o->payment_status,
                    $o->status,
                    $o->created_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }

    private function filteredQuery(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('order_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        return $query;
    }
}
