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
            <button type="button" class="btn btn-success" onclick="window.print()">
                        <i class="bi bi-printer"></i> Cetak
            </button>
            <a href="{{ route('transaksi.index') }}"
            class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
            
        </div>
    </div>
 
    {{-- Filter Form --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="bi bi-funnel"></i>
                Filter Laporan
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    {{-- Dari Tanggal --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            Dari Tanggal
                        </label>
                        <input type="date"
                            name="dari"
                            class="form-control"
                            value="{{ request('dari') }}">
                    </div>

                    {{-- Sampai Tanggal --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            Sampai Tanggal
                        </label>
                        <input type="date"
                            name="sampai"
                            class="form-control"
                            value="{{ request('sampai') }}">
                    </div>

                    {{-- Status --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>

                            <option value="Dipinjam"
                                {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>
                                Dipinjam
                            </option>

                            <option value="Dikembalikan"
                                {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>
                                Dikembalikan
                            </option>
                        </select>
                    </div>

                    {{-- Anggota --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Anggota
                        </label>

                        <select name="anggota_id" class="form-select">
                            <option value="">Semua Anggota</option>

                            @foreach($anggotas as $anggota)
                                <option value="{{ $anggota->id }}"
                                    {{ request('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="col-md-3">
                        <label class="form-label d-block">&nbsp;</label>

                        <div class="d-grid gap-2 d-md-flex">

                            <button type="submit"
                                    class="btn btn-primary flex-fill">
                                <i class="bi bi-funnel"></i>
                                Filter
                            </button>

                            <a href="{{ route('laporan.index') }}"
                            class="btn btn-secondary flex-fill">
                                <i class="bi bi-arrow-clockwise"></i>
                                Reset
                            </a>

                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
 
    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h6>Total Transaksi</h6>
                    <h3>{{ $summary['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h6>Dipinjam</h6>
                    <h3>{{ $summary['dipinjam'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h6>Dikembalikan</h6>
                    <h3>{{ $summary['dikembalikan'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h6>Total Denda</h6>
                    <h3>Rp {{ number_format($summary['total_denda'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
 
    {{-- Tabel Laporan --}}
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th><th>Kode</th><th>Anggota</th><th>Buku</th>
                        <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $trx->kode_transaksi }}</td>
                        <td>{{ $trx->anggota->nama }}</td>
                        <td>{{ $trx->buku->judul }}</td>
                        <td>{{ $trx->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $trx->tanggal_dikembalikan?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $trx->status === 'Dipinjam' ? 'warning' : 'success' }}">
                                {{ $trx->status }}
                            </span>
                        </td>
                        <td>{{ $trx->denda ? 'Rp ' . number_format($trx->denda, 0, ',', '.') : '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">Tidak ada data transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
 
{{-- Print CSS --}}
<style>
@media print {
    .card-body form, .btn, nav, footer { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
}
</style>
@endsection