@extends('layouts.app')
@section('title', 'Struk Pesanan')

@section('content')
<div class="card mx-auto" style="max-width: 400px;">
    <div class="card-body">
        <h4 class="text-center mb-3">🍽 K-Kitchen</h4>
        <p><strong>Nama Pelanggan:</strong> {{ $order->customer_name }}</p>
        <p><strong>Nomor Meja:</strong> {{ $order->table_number }}</p>
        <hr>
        <ul class="list-group mb-3">
            @foreach($order->orderItems as $item)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $item->menu->name }} x {{ $item->quantity }}
                <span>Rp {{ number_format($item->subtotal,0,',','.') }}</span>
            </li>
            @endforeach
        </ul>
        <h5 class="text-end">Total: Rp {{ number_format($order->total_price,0,',','.') }}</h5>
        <p class="text-center mt-3"><em>Terima kasih atas pesanan Anda!</em></p>
    </div>
</div>
@endsection
