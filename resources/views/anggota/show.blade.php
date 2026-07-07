@php
$totalPinjam = $anggota->transaksis->count();
$totalDenda = $anggota->transaksis->sum('denda');
$sedangDipinjam = $anggota->transaksis->where('status','Dipinjam')->count();
$sudahKembali = $anggota->transaksis->where('status','Dikembalikan')->count();
@endphp
@extends('layouts.app')
@section('title', $anggota->nama)
@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Anggota</a></li>
                <li class="breadcrumb-item active">{{ $anggota->nama }}</li>
            </ol>
        </nav>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-person-vcard"></i> Detail Anggota</h4>
            </div>
            <div class="card-body">
                <h2 class="mb-3">{{ $anggota->nama }}</h2>
                <div class="mb-4">
                    @if($anggota->status == 'Aktif')
                        <span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Aktif</span>
                    @else
                        <span class="badge bg-danger fs-6"><i class="bi bi-x-circle"></i> Nonaktif</span>
                    @endif
                    <span class="badge bg-primary fs-6 ms-2"><i class="bi bi-person"></i> {{ $anggota->jenis_kelamin }}</span>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <td width="220" class="fw-bold"><i class="bi bi-upc text-success"></i> Kode Anggota</td>
                        <td>: {{ $anggota->kode_anggota }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="bi bi-envelope text-success"></i> Email</td>
                        <td>: {{ $anggota->email }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="bi bi-telephone text-success"></i> Telepon</td>
                        <td>: {{ $anggota->telepon }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="bi bi-geo-alt text-success"></i> Alamat</td>
                        <td>: {{ $anggota->alamat }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="bi bi-calendar-heart text-success"></i> Tanggal Lahir</td>
                        <td>: {{ \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="bi bi-briefcase text-success"></i> Pekerjaan</td>
                        <td>: {{ $anggota->pekerjaan ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="bi bi-calendar-check text-success"></i> Tanggal Daftar</td>
                        <td>: {{ \Carbon\Carbon::parse($anggota->tanggal_daftar)->format('d F Y') }}</td>
                    </tr>
                </table>
                <hr>
                <div class="row text-muted small">
                    <div class="col-md-6"><i class="bi bi-clock"></i> Dibuat : {{ $anggota->created_at->format('d M Y H:i') }}</div>
                    <div class="col-md-6 text-end"><i class="bi bi-clock-history"></i> Update : {{ $anggota->updated_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="bi bi-gear"></i> Aksi</h6>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('anggota.edit',$anggota->id) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Anggota</a>
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-success"><i class="bi bi-arrow-left"></i> Kembali</a>
                <hr>
                <form action="{{ route('anggota.destroy',$anggota->id) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger w-100 btn-delete" data-nama="{{ $anggota->nama }}"><i class="bi bi-trash"></i> Hapus Anggota</button>
                </form>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h6>
            </div>
            <div class="card-body">
                @if($anggota->status == 'Aktif')
                    <div class="alert alert-success mb-0"><i class="bi bi-check-circle"></i> Anggota masih aktif dan dapat melakukan transaksi peminjaman.</div>
                @else
                    <div class="alert alert-danger mb-0"><i class="bi bi-x-circle"></i> Anggota sedang nonaktif dan tidak dapat melakukan transaksi.</div>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card border-primary shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-journal-bookmark fs-2 text-primary"></i>
                <h6 class="mt-2">Total Pinjam</h6>
                <h3>{{ $totalPinjam }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-book fs-2 text-warning"></i>
                <h6 class="mt-2">Sedang Dipinjam</h6>
                <h3>{{ $sedangDipinjam }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-check-circle fs-2 text-success"></i>
                <h6 class="mt-2">Sudah Kembali</h6>
                <h3>{{ $sudahKembali }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack fs-2 text-danger"></i>
                <h6 class="mt-2">Total Denda</h6>
                <h5>Rp {{ number_format($totalDenda,0,',','.') }}</h5>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Timeline Peminjaman</h5>
        <div>
            <button class="btn btn-sm btn-light filter-btn active" data-filter="all">Semua</button>
            <button class="btn btn-sm btn-warning filter-btn" data-filter="Dipinjam">Dipinjam</button>
            <button class="btn btn-sm btn-success filter-btn" data-filter="Dikembalikan">Dikembalikan</button>
        </div>
    </div>
    <div class="card-body">
        {{-- MODIFIKASI: Menambahkan container timeline dengan CSS line --}}
        <div class="position-relative ps-3" style="border-left: 3px solid #dee2e6;">
            @forelse($anggota->transaksis->sortByDesc('tanggal_pinjam') as $trx)
                <div class="timeline-item position-relative mb-4" data-status="{{ $trx->status }}">
                    
                    {{-- MODIFIKASI: Bulatan indikator pada garis timeline sesuai status --}}
                    <div class="position-absolute" style="left: -25px; top: 5px; width: 14px; height: 14px; border-radius: 50%; border: 3px solid #fff; 
                        background-color: {{ $trx->status == 'Dipinjam' ? '#ffc107' : '#198754' }}; box-shadow: 0 0 0 3px {{ $trx->status == 'Dipinjam' ? 'rgba(255,193,7,.3)' : 'rgba(25,135,84,.3)' }};">
                    </div>

                    <div class="card border-0 shadow-sm bg-light ms-2">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">
                                    <i class="bi bi-calendar-event text-primary"></i> 
                                    <strong>{{ $trx->tanggal_pinjam->format('d M Y') }}</strong>
                                </small>
                                <div>
                                    @if($trx->status=='Dipinjam')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock-history"></i> Dipinjam</span>
                                    @else
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Dikembalikan</span>
                                    @endif
                                    @if($trx->denda > 0)
                                        <span class="badge bg-danger ms-1"><i class="bi bi-cash"></i> Denda Rp {{ number_format($trx->denda,0,',','.') }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <h5 class="text-dark fw-semibold mb-1">{{ $trx->buku->judul }}</h5>
                            
                            <div class="text-muted small">
                                <span>Kode Transaksi: <code class="text-secondary">{{ $trx->kode_transaksi }}</code></span>
                                @if($trx->status == 'Dipinjam' && now()->greaterThan(\Carbon\Carbon::parse($trx->tanggal_kembali)))
                                    @php
                                        $terlambat = round(\Carbon\Carbon::parse($trx->tanggal_kembali)->diffInDays(now()));
                                    @endphp
                                    <span class="text-danger ms-2 fw-bold"><i class="bi bi-exclamation-circle"></i> Terlambat {{ $terlambat }} Hari</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5" style="margin-left: -1rem;">
                    <i class="bi bi-journal-x display-4 text-secondary"></i>
                    <h5 class="mt-3">Belum ada riwayat peminjaman</h5>
                    <p class="text-muted mb-0">Anggota ini belum pernah meminjam buku.</p>
                </div>
            @endforelse
        </div>
    </div>

@push('scripts')
<script>
document.querySelector('.btn-delete').addEventListener('click', function () {
    const form = this.closest('form');
    const nama = this.dataset.nama;
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Yakin ingin menghapus anggota "${nama}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545'
    }).then((result)=>{
        if(result.isConfirmed){
            form.submit();
        }
    });
});
document.querySelectorAll('.filter-btn').forEach(btn=>{
    btn.addEventListener('click',function(){
        document.querySelectorAll('.filter-btn').forEach(b=>{
            b.classList.remove('active');
        });
        this.classList.add('active');
        let filter=this.dataset.filter;
        document.querySelectorAll('.timeline-item').forEach(item=>{
            if(filter=="all"){
                item.style.display='block';
            }else{
                item.style.display=item.dataset.status==filter?'block':'none';
            }
        });
    });
});
</script>
@endpush
@endsection