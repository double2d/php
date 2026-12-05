@extends('layouts.app')

@section('title', 'Giỏ Hàng — Sóng Xanh Books')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="section-pill mb-2"><i class="bi bi-bag-heart me-1"></i>Giỏ hàng của bạn</span>
                <h2 class="fw-bold mb-0" style="color: var(--ocean-900);">Giỏ Hàng Sách Mới</h2>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-ocean-outline btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i>Tiếp tục chọn sách
            </a>
        </div>

        @if (! empty($warnings))
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Lưu ý về giá &amp; tồn kho:</div>
                <ul class="mb-0 small ps-3">
                    @foreach ($warnings as $warn)
                        <li>{{ $warn }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="cart-ajax-warning" class="alert alert-warning border-0 shadow-sm rounded-4 mb-3 d-none"></div>

        @if ($items->isEmpty())
            <div class="p-5 rounded-5 glass-ocean text-center">
                <i class="bi bi-bag-x fs-1 text-primary d-block mb-3"></i>
                <h5 class="fw-bold">Giỏ hàng đang trống</h5>
                <p class="text-muted small mb-4">Hãy khám phá tủ sách mới để thêm những cuốn sách yêu thích vào giỏ nhé.</p>
                <a href="{{ route('books.index') }}" class="btn btn-ocean px-4 py-2">Khám phá sách ngay</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="p-4 rounded-4 glass-ocean">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sách</th>
                                        <th>Đơn giá</th>
                                        <th style="width: 170px;">Số lượng</th>
                                        <th>Thành tiền</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        @php
                                            $unitPrice = $item->book->sale_price ?? $item->book->price;
                                            $subTotal = $unitPrice * $item->quantity;
                                            $outOfStock = ! $item->book->is_active || $item->book->stock_quantity < 1;
                                        @endphp
                                        <tr data-item-id="{{ $item->id }}">
                                            <td>
                                                <a href="{{ route('books.show', $item->book->slug) }}" class="fw-bold text-decoration-none" style="color: var(--ocean-900);">
                                                    {{ $item->book->title }}
                                                </a>
                                                <div class="small text-muted">{{ $item->book->author }}</div>
                                                @if ($outOfStock)
                                                    <span class="badge rounded-pill text-bg-danger mt-1">Hết hàng</span>
                                                @elseif ($item->quantity > $item->book->stock_quantity)
                                                    <span class="badge rounded-pill text-bg-warning mt-1">Vượt tồn kho (còn {{ $item->book->stock_quantity }})</span>
                                                @endif
                                            </td>
                                            <td class="fw-semibold" style="color: var(--ocean-700);">
                                                {{ number_format((float) $unitPrice, 0, ',', '.') }}đ
                                            </td>
                                            <td>
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-1 cart-qty-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="button" class="btn btn-ocean-outline btn-sm px-2 js-qty-dec">-</button>
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $item->book->stock_quantity) }}" class="form-control form-control-sm text-center js-qty-input" style="width: 62px;">
                                                    <button type="button" class="btn btn-ocean-outline btn-sm px-2 js-qty-inc">+</button>
                                                </form>
                                            </td>
                                            <td class="fw-bold js-item-subtotal">{{ number_format((float) $subTotal, 0, ',', '.') }}đ</td>
                                            <td class="text-end">
                                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="p-4 rounded-4 glass-ocean">
                        <h5 class="fw-bold mb-3" style="color: var(--ocean-900);">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Tổng số lượng:</span>
                            <strong class="text-dark"><span id="cart-total-qty">{{ $items->sum('quantity') }}</span> cuốn</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="fw-semibold">Tạm tính:</span>
                            <span id="cart-total-amount" class="fs-5 fw-bold" style="color: var(--ocean-700);">{{ number_format((float) $total, 0, ',', '.') }}đ</span>
                        </div>

                        @auth
                            <a href="{{ route('checkout') }}" class="btn btn-ocean w-100 py-2">
                                <i class="bi bi-bag-check me-2"></i>Tiến hành đặt hàng
                            </a>
                        @else
                            <p class="small text-muted mb-3">Vui lòng đăng nhập để hoàn tất đặt hàng (giỏ hàng của bạn sẽ được giữ nguyên).</p>
                            <a href="{{ route('login') }}" class="btn btn-ocean w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập để đặt hàng
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const warningBox = document.getElementById('cart-ajax-warning');

        async function syncQty(form, input) {
            const url = form.getAttribute('action');
            const qty = Math.max(1, parseInt(input.value || '1', 10));
            input.value = qty;

            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ quantity: qty })
                });
                if (!res.ok) return;
                const data = await res.json();
                if (!data.success) return;

                input.value = data.quantity;
                const row = form.closest('tr');
                if (row) {
                    const subEl = row.querySelector('.js-item-subtotal');
                    if (subEl) subEl.textContent = data.item_subtotal_formatted;
                }
                const totalQtyEl = document.getElementById('cart-total-qty');
                const totalAmtEl = document.getElementById('cart-total-amount');
                if (totalQtyEl) totalQtyEl.textContent = data.total_quantity;
                if (totalAmtEl) totalAmtEl.textContent = data.total_formatted;

                if (warningBox) {
                    if (data.warning) {
                        warningBox.textContent = data.warning;
                        warningBox.classList.remove('d-none');
                    } else {
                        warningBox.classList.add('d-none');
                    }
                }
            } catch (e) {
                form.submit();
            }
        }

        document.querySelectorAll('.cart-qty-form').forEach(form => {
            const input = form.querySelector('.js-qty-input');
            const dec = form.querySelector('.js-qty-dec');
            const inc = form.querySelector('.js-qty-inc');

            dec?.addEventListener('click', () => {
                input.value = Math.max(1, parseInt(input.value || '1', 10) - 1);
                syncQty(form, input);
            });
            inc?.addEventListener('click', () => {
                input.value = parseInt(input.value || '1', 10) + 1;
                syncQty(form, input);
            });
            input?.addEventListener('change', () => syncQty(form, input));
        });
    })();
</script>
@endpush
