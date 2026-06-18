@extends('layouts.master')
@section('title', 'Tambah Kategori')

@section('content')
<div class="container" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="bi bi-tags text-primary me-2"></i>Tambah Kategori Baru</h4>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius:12px;">
        <div class="card-body p-4">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Pakaian Pria" autocomplete="off">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Slug (Otomatis)</label>
                    <input type="text" name="slug" id="slug" class="form-control bg-light @error('slug') is-invalid @enderror" value="{{ old('slug') }}" readonly>
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Deskripsi opsional...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Kategori</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary px-4">Simpan Kategori</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        // Otomatisasi pembuatan slug dari field nama kategori
        nameInput.addEventListener('input', function() {
            let text = this.value;
            let slug = text.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '') // Bersihkan simbol aneh
                .replace(/\s+/g, '-')         // Spasi diubah jadi strip
                .replace(/-+/g, '-');         // Satukan jika ada strip berlebih
            slugInput.value = slug;
        });
    });
</script>
@endpush
