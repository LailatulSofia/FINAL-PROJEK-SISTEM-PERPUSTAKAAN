@extends('layouts.app')
@section('title','Global Search')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1"><i class="bi bi-search text-primary"></i> Hasil Pencarian</h4>
                <small class="text-muted">Kata kunci :
                    <span class="fw-bold text-primary">"{{ $keyword }}"</span>
                </small>
            </div>
            <span class="badge bg-primary fs-6">
                Total :
                {{ $results['buku']->count()+$results['anggota']->count()+$results['transaksi']->count() }}
                hasil
            </span>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#tab-buku">
                <i class="bi bi-book"></i> Buku
                <span class="badge bg-primary ms-1">{{ $results['buku']->count() }}</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-anggota">
                <i class="bi bi-people"></i> Anggota
                <span class="badge bg-success ms-1">{{ $results['anggota']->count() }}</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-transaksi">
                <i class="bi bi-receipt"></i> Transaksi
                <span class="badge bg-warning text-dark ms-1">{{ $results['transaksi']->count() }}</span>
            </a>
        </li>
    </ul>

    <div class="tab-content">

        {{-- ==================== BUKU ==================== --}}
        <div class="tab-pane fade show active" id="tab-buku">

            @forelse($results['buku'] as $buku)
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-2">
                            <i class="bi bi-book text-primary"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($buku->judul)) !!}
                        </h5>

                        <div class="text-muted mb-1">
                            <i class="bi bi-person"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($buku->pengarang)) !!}
                        </div>

                        <div class="text-muted">
                            <i class="bi bi-tag"></i>
                            {{ $buku->kategori }}
                        </div>
                    </div>

                    <div class="text-end">

                        @if($buku->stok>0)
                            <span class="badge bg-success mb-2">Stok {{ $buku->stok }}</span>
                        @else
                            <span class="badge bg-danger mb-2">Habis</span>
                        @endif

                        <br>

                        <a href="{{ route('buku.show',$buku->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                    </div>

                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-search display-4 text-secondary"></i>
                <h5 class="mt-3">Tidak ada buku ditemukan</h5>
                <p class="text-muted">Tidak ada buku yang sesuai dengan <b>"{{ $keyword }}"</b></p>
            </div>
            @endforelse

        </div>

        {{-- ==================== ANGGOTA ==================== --}}
        <div class="tab-pane fade" id="tab-anggota">

            @forelse($results['anggota'] as $anggota)
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-2">
                            <i class="bi bi-person text-success"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($anggota->nama)) !!}
                        </h5>

                        <div class="text-muted mb-1">
                            <i class="bi bi-envelope"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($anggota->email)) !!}
                        </div>

                        <div class="text-muted">
                            <i class="bi bi-credit-card"></i>
                            {{ $anggota->kode_anggota }}
                        </div>
                    </div>

                    <div class="text-end">

                        <span class="badge bg-{{ $anggota->status=='Aktif'?'success':'danger' }}">
                            {{ $anggota->status }}
                        </span>

                        <br><br>

                        <a href="{{ route('anggota.show',$anggota->id) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                    </div>

                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-search display-4 text-secondary"></i>
                <h5 class="mt-3">Tidak ada anggota ditemukan</h5>
                <p class="text-muted">Tidak ada anggota yang sesuai dengan <b>"{{ $keyword }}"</b></p>
            </div>
            @endforelse

        </div>

        {{-- ==================== TRANSAKSI ==================== --}}
        <div class="tab-pane fade" id="tab-transaksi">

            @forelse($results['transaksi'] as $trx)
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <h5 class="mb-2">
                            <i class="bi bi-receipt text-warning"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($trx->kode_transaksi)) !!}
                        </h5>

                        <div class="text-muted mb-1">
                            <i class="bi bi-person"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($trx->anggota->nama)) !!}
                        </div>

                        <div class="text-muted">
                            <i class="bi bi-book"></i>
                            {!! str_ireplace($keyword,'<mark>'.$keyword.'</mark>',e($trx->buku->judul)) !!}
                        </div>
                    </div>

                    <div class="text-end">

                        <span class="badge bg-{{ $trx->status=='Dipinjam'?'warning text-dark':'success' }}">
                            {{ $trx->status }}
                        </span>

                        <br><br>

                        <a href="{{ route('transaksi.show',$trx->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                    </div>

                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-search display-4 text-secondary"></i>
                <h5 class="mt-3">Tidak ada transaksi ditemukan</h5>
                <p class="text-muted">Tidak ada transaksi yang sesuai dengan <b>"{{ $keyword }}"</b></p>
            </div>
            @endforelse

        </div>

    </div>

</div>
@endsection