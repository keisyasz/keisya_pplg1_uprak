@extends('layouts.app')
@section('title', 'Form Pesanan')

@section('content')
<div class="card shadow-sm rounded-3">
    <div class="card-header bg-dark text-white rounded-3">
      <h4 class="mb-0">📝 Form Pesanan</h4>
    </div>
    
    <div class="card-body p-4">
        <form action="{{ route('pesanan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="customer_name" class="form-label">Nama Pelanggan</label>
                <input type="text" name="customer_name" id="customer_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="table_number" class="form-label">Nomor Meja</label>
                <input type="number" name="table_number" id="table_number" class="form-control" required min="1">
            </div>

            <h5 class="mt-4 mb-3">Pilih Menu dan Jumlah</h5>
            <div class="row">
                @foreach($menus as $menu)
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm rounded-3 p-3 h-100">
                        <h6>{{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}</h6>
                        <p class="mb-2">
                            <span class="badge {{ $menu->category == 'makanan' ? 'bg-warning text-dark' : 'bg-info text-dark' }} rounded-pill">{{ ucfirst($menu->category) }}</span>
                        </p>
                        <div class="mb-2">
                            <label for="menu_{{ $menu->id }}" class="form-label">Jumlah</label>
                            <input type="number" name="menus[{{ $menu->id }}]" id="menu_{{ $menu->id }}" class="form-control" min="0" value="0">
                        </div>
                        <p class="mb-0"><small>{{ $menu->description }}</small></p>
                    </div>
                </div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary shadow-sm rounded-pill mt-3">Kirim Pesanan</button>
        </form>
    </div>
</div>
@endsection
