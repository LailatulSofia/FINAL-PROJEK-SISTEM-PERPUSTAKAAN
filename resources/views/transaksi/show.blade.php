@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="bi bi-receipt"></i>
            Detail Transaksi
        </h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            @if(
                $transaksi->status == 'Dipinjam' &&
                now()->startOfDay()->gt($transaksi->tanggal_kembali->copy()->startOfDay())
            )

                @php
                    $hariTerlambat = $transaksi->tanggal_kembali
                        ->copy()
                        ->startOfDay()
                        ->diffInDays(now()->startOfDay());
                @endphp

                <div class="alert alert-danger border-start border-5 border-danger shadow-sm mb-4">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill fs-2 me-3"></i>
                        <div>
                            <h5 class="mb-2 fw-bold">
                                Buku Terlambat Dikembalikan
                            </h5>
                            <p class="mb-2">
                                Transaksi ini telah melewati batas waktu pengembalian buku.
                            </p>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">Jatuh Tempo</small><br>
                                    <strong>{{ $transaksi->tanggal_kembali->format('d F Y') }}</strong>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">Status</small><br>

                                    <span class="badge bg-danger">
                                        Terlambat {{ $hariTerlambat }} Hari
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    Estimasi Denda
                                </small>
                                <h5 class="text-danger fw-bold mb-0">
                                    Rp {{ number_format($hariTerlambat * 5000,0,',','.') }}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <table class="table table-bordered align-middle">
                <tr>
                    <th width="30%">Kode Transaksi</th>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                </tr>
                <tr>
                    <th>Nama Anggota</th>
                    <td>{{ $transaksi->anggota->nama }}</td>
                </tr>
                <tr>
                    <th>Judul Buku</th>
                    <td>{{ $transaksi->buku->judul }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td>{{ $transaksi->tanggal_pinjam->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Tanggal Harus Kembali</th>
                    <td>{{ $transaksi->tanggal_kembali->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($transaksi->status == 'Dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @else
                            <span class="badge bg-success">Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Dikembalikan</th>
                    <td>
                        {{ $transaksi->tanggal_dikembalikan ? $transaksi->tanggal_dikembalikan->format('d-m-Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <th>Total Denda</th>
                    <td>
                        @php
                            if ($transaksi->status == 'Dipinjam') {
                                $terlambat = max(0, now()->startOfDay()->diffInDays($transaksi->tanggal_kembali->startOfDay(), false) * -1);
                                $estimasiDenda = $terlambat * 5000;
                            } else {
                                $estimasiDenda = $transaksi->denda;
                            }
                        @endphp

                        <span class="fw-bold text-danger">
                            Rp {{ number_format($estimasiDenda,0,',','.') }}
                        </span>

                        @if($transaksi->status == 'Dipinjam' && $estimasiDenda > 0)
                            <br>
                            <small class="text-danger">
                                Terlambat {{ $terlambat }} hari
                            </small>
                        @endif
                    </td>
                </tr>
                @if($transaksi->keterangan)
                <tr>
                    <th>Keterangan</th>
                    <td>{{ $transaksi->keterangan }}</td>
                </tr>
                @endif
            </table>

           <div class="mt-4 d-flex justify-content-between">

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                @if($transaksi->status == 'Dipinjam')
                    <form id="kembali-form" action="{{ route('transaksi.kembalikan', $transaksi->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button type="button" id="btn-kembalikan" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Kembalikan Buku
                        </button>
                    </form>
                @else
                    <div class="text-end">
                        <div class="alert alert-success py-2 px-3 mb-2">
                            <i class="bi bi-check-circle-fill"></i>
                            Buku sudah dikembalikan
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnKembalikan = document.getElementById('btn-kembalikan');
        const formKembali = document.getElementById('kembali-form');

        if (btnKembalikan) {
            btnKembalikan.addEventListener('click', function (e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Konfirmasi Pengembalian',
                    text: 'Apakah Anda yakin ingin memproses pengembalian buku ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Kembalikan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        formKembali.submit();
                    }
                });
            });
        }
    });
</script>
@endpush