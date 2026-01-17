@extends('product::layouts.admin-layout')

@section('title', 'Edit Barang')

@php
    $header = 'Edit Barang: ' . $product->nama;
@endphp

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm bg-dark-custom border-0">
                <div class="card-body">
                    <form action="{{ route('admin.product.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('product::admin.components.form-fields', ['product' => $product])

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <div>
                                <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash me-1"></i>
                                        Hapus Barang
                                    </button>
                                </form>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Update Barang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
