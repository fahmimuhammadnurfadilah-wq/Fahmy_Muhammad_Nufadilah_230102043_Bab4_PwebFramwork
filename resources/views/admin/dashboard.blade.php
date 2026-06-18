@extends('layouts.master')
@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1"><i class="bi bi-speedometer2 text-primary me-2"></i>Admin Dashboard</h4>
    <p class="text-muted small">Selamat datang kembali di panel manajemen toko Anda.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-2">Total Produk</h6>
                        <h2 class="fw-bold mb-1">{{ $totalProducts }}</h2>
                        <span class="text-success small fw-semibold">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ $activeProducts }} Produk Aktif
                        </span>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary p-3" style="border-radius: 12px;">
                        <i class="bi bi-box-seam fs-3 d-block"></i>
                    </div>
                </div>
                <hr class="text-muted opacity-25 my-3">
                <a href="{{ route('products.index') }}" class="text-primary text-decoration-none small fw-semibold d-flex align-items-center gap-1">
                    Kelola Produk <i class="bi bi-arrow-right small"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold mb-2">Total Kategori</h6>
                        <h2 class="fw-bold mb-1">{{ $totalCategories }}</h2>
                        <span class="text-success small fw-semibold">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ $activeCategories }} Kategori Aktif
                        </span>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning p-3" style="border-radius: 12px;">
                        <i class="bi bi-tags fs-3 d-block"></i>
                    </div>
                </div>
                <hr class="text-muted opacity-25 my-3">
                <a href="{{ route('categories.index') }}" class="text-warning text-decoration-none small fw-semibold d-flex align-items-center gap-1">
                    Kelola Kategori <i class="bi bi-arrow-right small"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Panduan Navigasi Cepat</h5>
        <p class="text-muted mb-4">Gunakan pintasan di bawah ini untuk menguji seluruh fitur yang sudah dikerjakan pada Bab 3 ini:</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary px-3">
                <i class="bi bi-box-seam me-2"></i>Buka Manajemen Produk
            </a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-warning px-3">
                <i class="bi bi-tags me-2"></i>Buka CRUD Kategori (Challenge)
            </a>
        </div>
    </div>
</div>
@endsection
