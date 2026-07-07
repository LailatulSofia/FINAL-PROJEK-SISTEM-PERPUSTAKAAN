@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="bi bi-file-earmark-text"></i>
            Laporan Transaksi
        </h2>

        <div class="d-flex gap-2">
            <a href="{{ route('transaksi.export.pdf', request()->query()) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                Export PDF
            </a>

            <a href="{{ route('transaksi.index') }}"
            class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <strong><i class="bi bi-filter"></i> Filter Laporan</strong>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('transaksi.laporan') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Anggota</label>
                        <select name="anggota_id" class="form-select">
                            <option value="">Semua</option>
                            @foreach($anggotas as $anggota)
                                <option value="{{ $anggota->id }}" {{ request('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Info Ringkasan (Widgets) --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="alert alert-primary d-flex justify-content-between align-items-center py-3">
                <span><strong>Total Transaksi :</strong></span>
                <span class="fs-5 fw-bold">{{ $totalTransaksi }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="alert alert-danger d-flex justify-content-between align-items-center py-3">
                <span><strong>Total Denda :</strong></span>
                <span class="fs-5 fw-bold">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Data Table Card --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Kode</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold text-secondary">{{ $transaksi->kode_transaksi }}</td>
                                <td>{{ $transaksi->anggota->nama }}</td>
                                <td>{{ $transaksi->buku->judul }}</td>
                                <td>{{ $transaksi->tanggal_pinjam->format('d-m-Y') }}</td>
                                <td>
                                    @if($transaksi->status == 'Dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                                <td>

                                    @if($transaksi->status == 'Dikembalikan')

                                        @if($transaksi->denda > 0)

                                            <span class="text-success fw-bold">
                                                Rp {{ number_format($transaksi->denda,0,',','.') }}
                                            </span>

                                        @else
                                            <span class="text-secondary">-</span>
                                        @endif
                                    @else
                                        @php
                                            $hariTerlambat = 0;
                                            $denda = 0;

                                            if(now()->greaterThan($transaksi->tanggal_kembali)){

                                                $hariTerlambat = $transaksi->tanggal_kembali
                                                    ->copy()
                                                    ->startOfDay()
                                                    ->diffInDays(now()->startOfDay());

                                                $denda = $hariTerlambat * 5000;
                                            }
                                        @endphp

                                        @if($denda > 0)
                                            <span class="text-danger fw-bold">
                                                Rp {{ number_format($denda,0,',','.') }}
                                            </span>
                                        @else
                                            <span class="text-secondary">-</span>
                                        @endif
                                    @endif

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i> Tidak ada data laporan ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection