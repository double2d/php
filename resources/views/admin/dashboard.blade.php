@extends('layouts.admin')

@section('title', 'Dashboard Quản Trị — Bookstore')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Tổng Quan</h3>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i>Xem báo cáo chi tiết
        </a>
    </div>

    {{-- Thống kê nhanh --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Tổng đơn hàng</div>
                    <div class="fs-3 fw-bold text-primary">{{ number_format($totalOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Đơn chờ xử lý</div>
                    <div class="fs-3 fw-bold text-warning">{{ number_format($pendingOrders) }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Doanh thu (đơn hợp lệ)</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($totalRevenue, 0, ',', '.') }}đ</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Tổng đầu sách</div>
                    <div class="fs-3 fw-bold text-info">{{ number_format($totalBooks) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Khách hàng</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($totalCustomers) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Biểu đồ doanh thu 14 ngày --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Doanh thu 14 ngày gần nhất</div>
                <div class="card-body">
                    <canvas id="revenueChart" height="120"></canvas>
                </div>
            </div>
        </div>

        {{-- Cảnh báo sách sắp hết hàng --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Sắp hết hàng (&le; 5 cuốn)
                </div>
                <div class="list-group list-group-flush small">
                    @forelse ($lowStockBooks as $book)
                        <a href="{{ route('admin.books.edit', $book) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span class="text-truncate me-2">{{ $book->title }}</span>
                            <span class="badge rounded-pill {{ $book->stock_quantity <= 0 ? 'text-bg-danger' : 'text-bg-warning' }}">
                                Còn {{ $book->stock_quantity }}
                            </span>
                        </a>
                    @empty
                        <div class="p-3 text-muted">Tồn kho các sách đều ổn định.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Top sách bán chạy --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Top 5 Sách bán chạy</div>
                <div class="list-group list-group-flush small">
                    @foreach ($topBooks as $b)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-truncate me-2">{{ $b->title }}</span>
                            <span class="badge text-bg-primary">{{ (int) ($b->sold_qty ?? 0) }} đã bán</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Top khách hàng --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Top 5 Khách hàng</div>
                <div class="list-group list-group-flush small">
                    @foreach ($topCustomers as $c)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="text-truncate me-2">
                                <div class="fw-semibold">{{ $c->name }}</div>
                                <div class="text-muted">{{ $c->valid_orders_count }} đơn</div>
                            </div>
                            <span class="fw-bold text-success">{{ number_format((float) ($c->total_spent ?? 0), 0, ',', '.') }}đ</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Đơn mới nhất --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold d-flex justify-content-between">
                    <span>Đơn mới nhất</span>
                    <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none">Tất cả</a>
                </div>
                <div class="list-group list-group-flush small">
                    @foreach ($latestOrders as $ord)
                        <a href="{{ route('admin.orders.show', $ord) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">{{ $ord->order_code }}</div>
                                <div class="text-muted">{{ $ord->customer_name }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ number_format((float) $ord->total_amount, 0, ',', '.') }}đ</div>
                                <span class="badge text-bg-secondary">{{ $ord->status }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: @json($chartData),
                    backgroundColor: 'rgba(14, 165, 233, 0.7)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
</script>
@endpush
