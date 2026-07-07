@extends('layouts.app')
@section('title', 'Dashboard')
 
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 d-flex align-items-center gap-2 text-dark fw-semibold">Dashboard Perpustakaan</h2>
</div>

    {{-- Statistics Cards --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total Buku', $stats['total_buku'], 'bi-book', 'primary'],
            ['Anggota Aktif', $stats['total_anggota'], 'bi-people', 'success'],
            ['Sedang Dipinjam', $stats['sedang_dipinjam'], 'bi-journal-arrow-up', 'info'],
            ['Terlambat', $stats['terlambat'], 'bi-exclamation-triangle', 'danger'],
            ['Transaksi Hari Ini', $stats['transaksi_hari_ini'], 'bi-calendar-check', 'warning'],
            ['Buku Tersedia', $stats['buku_tersedia'], 'bi-bookshelf', 'secondary'],
            ['Total Transaksi', $stats['total_transaksi'], 'bi-receipt', 'dark'],
            ['Denda Bulan Ini', 'Rp ' . number_format($stats['denda_bulan_ini'], 0, ',', '.'), 'bi-cash', 'danger'],
        ] as [$label, $value, $icon, $color])
        <div class="col-xl-3 col-md-6">
            <div class="card border-{{ $color }} h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi {{ $icon }} fs-1 text-{{ $color }} me-3"></i>
                    <div>
                        <h6 class="text-muted mb-1">{{ $label }}</h6>
                        <h4 class="mb-0">{{ $value }}</h4>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
 
    {{-- Quick Actions --}}
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-lightning-charge"></i>
                Quick Actions
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('buku.create') }}" class="btn btn-primary w-100 py-3">
                        <i class="bi bi-book fs-3 d-block mb-2"></i>
                        Tambah Buku
                    </a>
                </div>

                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('anggota.create') }}" class="btn btn-success w-100 py-3">
                        <i class="bi bi-person-plus fs-3 d-block mb-2"></i>
                        Tambah Anggota
                    </a>
                </div>

                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-warning w-100 py-3 text-white">
                        <i class="bi bi-journal-plus fs-3 d-block mb-2"></i>
                        Peminjaman
                    </a>
                </div>

                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-info text-white w-100 py-3">
                        <i class="bi bi-arrow-return-left fs-3 d-block mb-2"></i>
                        Pengembalian
                    </a>
                </div>

                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary w-100 py-3">
                        <i class="bi bi-file-earmark-bar-graph fs-3 d-block mb-2"></i>
                        Laporan
                    </a>
                </div>

                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('buku.index') }}" class="btn btn-dark w-100 py-3">
                        <i class="bi bi-bookshelf fs-3 d-block mb-2"></i>
                        Daftar Buku
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Widget Buku Terlambat --}}
    @if($terlambat->count() > 0)
    <div class="card border-danger shadow-sm mb-4">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Buku Terlambat
            </h5>
            <span class="badge bg-light text-danger fs-6">
                {{ $terlambat->count() }} Terlambat
            </span>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Jatuh Tempo</th>
                        <th>Terlambat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($terlambat as $trx)
                    @php
                        $hari = \Carbon\Carbon::parse($trx->tanggal_kembali)
                                    ->startOfDay()
                                    ->diffInDays(now()->startOfDay());
                    @endphp
                    <tr>
                        <td>
                            <i class="bi bi-person text-primary"></i>
                            {{ $trx->anggota->nama }}
                        </td>
                        <td>
                            <i class="bi bi-book text-success"></i>
                            {{ $trx->buku->judul }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($trx->tanggal_kembali)->format('d M Y') }}
                        </td>
                        <td>
                            <span class="badge bg-danger">
                                Terlambat {{ $hari }} hari
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-sm btn-outline-danger">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="alert alert-success mb-4">
        <i class="bi bi-check-circle-fill"></i>
        Tidak ada buku yang terlambat dikembalikan.
    </div>
    @endif

    {{-- Charts --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Transaksi 6 Bulan Terakhir</div>
                <div class="card-body">
                    <canvas id="chartTransaksi" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Top 5 Buku Populer</div>
                <div class="card-body">
                    <canvas id="chartBuku" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
 
    {{-- Recent Transactions --}}
    <div class="card">
        <div class="card-header">Transaksi Terbaru</div>
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th><th>Anggota</th><th>Buku</th>
                        <th>Tgl Pinjam</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentTransaksi as $trx)
                    <tr>
                        <td>{{ $trx->kode_transaksi }}</td>
                        <td>{{ $trx->anggota->nama }}</td>
                        <td>{{ $trx->buku->judul }}</td>
                        <td>{{ $trx->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $trx->status === 'Dipinjam' ? 'warning' : 'success' }}">
                                {{ $trx->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
 
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Line chart — Transaksi 6 bulan terakhir
new Chart(document.getElementById('chartTransaksi'), {
    type: 'line',
    data: {
        labels: @json($chartData->pluck('bulan')),
        datasets: [
            { label: 'Peminjaman', data: @json($chartData->pluck('pinjam')),
              borderColor: '#0d6efd', tension: 0.3 },
            { label: 'Pengembalian', data: @json($chartData->pluck('kembali')),
              borderColor: '#198754', tension: 0.3 }
        ]
    },
    options: { responsive: true }
});
 
// Pie chart — Buku Populer
new Chart(document.getElementById('chartBuku'), {
    type: 'pie',
    data: {
        labels: @json($bukuPopuler->pluck('judul')),
        datasets: [{
            data: @json($bukuPopuler->pluck('transaksis_count')),
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>
@endpush
@endsection