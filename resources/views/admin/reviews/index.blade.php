@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá — Admin')

@section('content')
    <h3 class="fw-bold mb-3"><i class="bi bi-star me-2 text-primary"></i>Quản lý Đánh giá Sách</h3>

    <form action="{{ route('admin.reviews.index') }}" method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Sách</label>
                <select name="book_id" class="form-select form-select-sm">
                    <option value="">-- Tất cả sách --</option>
                    @foreach ($books as $b)
                        <option value="{{ $b->id }}" @selected((string) request('book_id') === (string) $b->id)>{{ $b->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Số sao</label>
                <select name="rating" class="form-select form-select-sm">
                    <option value="">-- Tất cả --</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected((string) request('rating') === (string) $i)>{{ $i }} sao</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Lọc</button>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary btn-sm">Xóa</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Người dùng</th>
                        <th>Sách</th>
                        <th>Sao</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td class="fw-semibold">{{ $review->user?->name ?? 'N/A' }}</td>
                            <td>{{ $review->book?->title ?? 'N/A' }}</td>
                            <td class="text-warning fw-bold">{{ $review->rating }} ★</td>
                            <td style="max-width: 340px;">{{ $review->comment }}</td>
                            <td>
                                <form action="{{ route('admin.reviews.toggleApproval', $review) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge border-0 {{ $review->is_approved ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $review->is_approved ? 'Đang hiện' : 'Đang ẩn' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Chưa có đánh giá nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $reviews->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
