@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
    <h2>
        Hasil pencarian :
        <span class="text-danger">"{{ $keyword }}"</span>
    </h2>
    <hr>

    @forelse($hasil as $kategori)
        <div class="card mb-3">
            <div class="card-body">
                <h4>
                    {!! str_ireplace(
                        $keyword,
                        '<mark>'.$keyword.'</mark>',
                        $kategori['nama']
                    ) !!}
                </h4>
                <p>{{ $kategori['deskripsi'] }}</p>
                <span class="badge bg-primary">
                    {{ $kategori['jumlah_buku'] }} Buku
                </span>
            </div>
        </div>
    @empty
        <div class="alert alert-danger">
            Tidak ada kategori yang ditemukan.
        </div>
    @endforelse

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
        Kembali
    </a>
@endsection