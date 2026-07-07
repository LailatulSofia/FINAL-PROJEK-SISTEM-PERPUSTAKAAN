@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
    <h2 class="mb-4">Daftar Kategori Buku</h2>

    <div class="row">
        @foreach($kategori_list as $kategori)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4>{{ $kategori['nama'] }}</h4>
                    <p>{{ $kategori['deskripsi'] }}</p>
                    <span class="badge bg-primary">
                        {{ $kategori['jumlah_buku'] }} Buku
                    </span>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-outline-primary btn-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection