@extends('layouts.app')

@section('title', 'Detail Kategori - ' . $kategori['nama'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('kategori.index') }}">Kategori</a>
            </li>
            <li class="breadcrumb-item active">
                {{ $kategori['nama'] }}
            </li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3>{{ $kategori['nama'] }}</h3>
            <p>{{ $kategori['deskripsi'] }}</p>
            <span class="badge bg-success">
                {{ $kategori['jumlah_buku'] }} Buku
            </span>
        </div>
    </div>

    <h4 class="mb-3">Daftar Buku</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
        @forelse($buku_list as $buku)
            <tr>
                <td>{{ $buku['judul'] }}</td>
                <td>{{ $buku['pengarang'] }}</td>
                <td>Rp {{ number_format($buku['harga'],0,',','.') }}</td>
                <td>{{ $buku['stok'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">
                    Tidak ada buku pada kategori ini.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-2">
        Kembali
    </a>
@endsection