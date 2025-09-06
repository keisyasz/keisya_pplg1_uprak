@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<div class="card shadow-sm rounded-3">
    <div class="card-header bg-dark text-white rounded-3"> 
        <h4 class="mb-0">📋 Daftar Menu</h4>
    </div>
    <div class="card-body p-4">
        <a href="{{ url('/') }}" class="btn btn-primary mb-3 shadow-sm rounded-pill">🏠 Beranda</a>
        <a href="{{ route('menus.create')}}" class="btn btn-success mb-3 shadow-sm rounded-pill">+ Tambah Menu</a>

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $index => $menu)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $menu->name }}</td>
                    <td class="text-center">
                        @if($menu->category == 'makanan')
                            <span class="badge bg-warning rounded-pill text-dark">Makanan</span>
                        @else
                            <span class="badge bg-info rounded-pill text-dark">Minuman</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td>{{ $menu->description }}</td>
                    <td class="text-center">
                        <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-warning btn-sm rounded-pill">Edit</a>
                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm rounded-pill" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
