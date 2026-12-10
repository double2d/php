@extends('layouts.admin')

@section('title', 'Thêm Sách Mới — Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Thêm Sách Mới</h3>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary btn-sm">Quay lại</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body">
            @include('admin.books._form')
        </div>
        <div class="card-footer bg-white text-end">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Lưu sách</button>
        </div>
    </form>
@endsection
