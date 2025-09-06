@extends('layouts.app')

@section('title', 'K-Kitchen')

@section('content')
<div class="container my-5">

    <!-- Header Section -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">🍽 K-Kitchen </h1>
        <p class="text-muted fs-5">Nikmati menu makanan dan minuman favoritmu dengan cepat dan mudah.</p>
        <a href="{{ route('menus.index') }}" class="btn btn-outline-primary me-2">Daftar Menu</a>
        <a href="{{ route('pesanan.create') }}" class="btn btn-outline-success">Buat Pesanan</a>
    </div>

    <!-- Menu Preview Section -->
    <h3 class="mb-4">Menu Pilihan</h3>
    <div class="row g-4">
        @foreach($menus as $menu)
        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $menu->name }}</h5>
                    <p class="text-muted">{{ ucfirst($menu->category) }}</p>
                    <p class="fw-bold">Rp {{ number_format($menu->price,0,',','.') }}</p>
                    <p class="card-text">{{ $menu->description }}</p>
                    <a href="{{ route('pesanan.create') }}" class="btn btn-sm btn-primary">Pesan Sekarang</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
