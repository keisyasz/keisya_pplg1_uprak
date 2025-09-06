@extends('layouts.app')
@section('title', 'Daftar Pesanan')

@section('content')
<div class="card shadow-sm rounded-3">
    <div class="card-header bg-dark text-white rounded-3">
        <h4 class="mb-0">📦 Daftar Pesanan</h4>
    </div>
    <div class="card-body p-4">

        <table class="table table-bordered table-striped table-hover shadow-sm">
            <thead class="table-secondary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Meja</th>
                    <th>Total Harga</th>
                    <th>Detail Pesanan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td class="text-center">{{ $order->table_number }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <ul class="mb-0">
                            @foreach($order->orderItems as $item)
                            <li>{{ $item->menu->name }} x {{ $item->quantity }} (Rp {{ number_format($item->subtotal, 0, ',', '.') }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-center">
                        @if($order->status == 'Diterima')
                            <span class="badge bg-success rounded-pill">Diterima</span>
                        @elseif($order->status == 'Diproses')
                            <span class="badge bg-warning rounded-pill">Diproses</span>
                        @else
                            <span class="badge bg-secondary rounded-pill">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <form action="{{ route('pesanan.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm rounded-pill">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
