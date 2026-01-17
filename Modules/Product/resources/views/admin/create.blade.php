@extends('product::layouts.admin-layout')

@section('title', 'Tambah Barang Baru')

@php
    $header = 'Tambah Barang Baru';
@endphp

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm bg-dark-custom border-0">
                <div class="card-body">
                    <form action="{{ route('admin.product.store') }}" method="POST">
                        @csrf

                        @include('product::admin.components.form-fields', ['product' => null])

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
