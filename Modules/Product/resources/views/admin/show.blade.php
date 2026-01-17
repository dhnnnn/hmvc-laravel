@extends('product::layouts.admin-layout')

@section('title', 'Detail Barang')

@php
    $header = 'Detail Barang';
@endphp

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm bg-dark-custom border-0">
                <div class="card-body">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">ID Barang</h6>
                                <p class="h5">#{{ $product->id }}</p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Nama Barang</h6>
                                <p class="h5 fw-bold">{{ $product->nama }}</p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Kategori</h6>
                                <p>
                                    @if ($product->kategori)
                                        <span class="badge bg-primary">{{ $product->kategori }}</span>
                                    @else
                                        <span class="text-muted">Tidak ada kategori</span>
                                    @endif
                                </p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Deskripsi</h6>
                                <p>{{ $product->deskripsi ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Harga</h6>
                                <p class="h4 text-success fw-bold">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Stok</h6>
                                <p>
                                    <span class="badge {{ $product->stok > 0 ? 'bg-success' : 'bg-danger' }} fs-6 px-3 py-2">
                                        {{ $product->stok }} unit
                                    </span>
                                </p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Dibuat Pada</h6>
                                <p>{{ $product->created_at->format('d M Y, H:i') }}</p>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-muted text-uppercase small">Terakhir Diupdate</h6>
                                <p>{{ $product->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top">
                        <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali ke Daftar
                        </a>

                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash me-1"></i>
                                    Hapus
                                </button>
                            </form>

                            <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil me-1"></i>
                                Edit Barang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
