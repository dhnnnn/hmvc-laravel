@extends('product::layouts.admin-layout')

@section('title', 'Daftar Barang')

@php
    $header = 'Daftar Barang';
@endphp

@section('content')

<div class="container">
    <div class="container-fluid px-0">
        <!-- Header Actions -->
        <div class="bg-dark-custom shadow-sm mb-3">
            <div class="container-fluid py-3 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="h5 mb-0 text-white">Semua Barang</h3>
                    <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah Barang Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-dark-custom shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover table-dark-custom mb-0">
                    <thead class="border-bottom border-2">
                        <tr>
                            <th class="py-3">ID</th>
                            <th class="py-3">Nama</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Stok</th>
                            <th class="py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="align-middle">{{ $product->id }}</td>
                                <td class="align-middle">
                                    <div class="fw-semibold">{{ $product->nama }}</div>
                                    @if ($product->deskripsi)
                                        <small class="text-muted">{{ Str::limit($product->deskripsi, 50) }}</small>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if ($product->kategori)
                                        <span class="badge bg-primary">{{ $product->kategori }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </td>
                                <td class="align-middle">
                                    <span class="badge {{ $product->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $product->stok }} unit
                                    </span>
                                </td>
                                <td class="align-middle text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.product.show', $product->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada barang. <a href="{{ route('admin.product.create') }}" class="text-decoration-none">Tambah barang baru</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="p-3 border-top">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
