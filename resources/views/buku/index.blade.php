@extends('layouts.app')
 
@section('title', 'Daftar Buku')
 
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 d-flex align-items-center gap-2 text-dark fw-semibold">
            <i class="bi bi-book text-primary"></i> 
            <span>Daftar Buku</span>
    </h2>

    <div class="d-flex gap-2">
        <a href="{{ route('buku.export') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>

        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    </div>
</div>

{{-- Form Pencarian --}}
<form action="{{ route('buku.search') }}" method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari judul..."
            value="{{ request('keyword') }}">
    </div>

    <div class="col-md-2">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            
            <option value="Programming" {{ request('kategori')=='Programming' ? 'selected' : '' }}>Programming</option>
            <option value="Database" {{ request('kategori')=='Database' ? 'selected' : '' }}>Database</option>
            <option value="Web Design" {{ request('kategori')=='Web Design' ? 'selected' : '' }}>Web Design</option>
            <option value="Networking" {{ request('kategori')=='Networking' ? 'selected' : '' }}>Networking</option>
        </select>
    </div>

    <div class="col-md-2">
        <select name="tahun" class="form-select">
            <option value="">Semua Tahun</option>
            @for($i=date('Y'); $i>=2020; $i--)
                <option value="{{ $i }}" {{ request('tahun')==$i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>

    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua</option>
            <option value="tersedia" {{ request('status')=='tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="habis" {{ request('status')=='habis' ? 'selected' : '' }}>Habis</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                <i class="bi bi-x"></i> Reset
            </a>
        </div>
</form>

{{-- Form Utama untuk Bulk Delete --}}
<form id="bulk-delete-form" action="{{ route('buku.bulk-delete') }}" method="POST">
    @csrf

    <div class="d-flex justify-content-between mb-3 align-items-center">
        <button type="button" class="btn btn-danger" id="btn-bulk-delete">
            <i class="bi bi-trash"></i> Hapus Terpilih
        </button>

        <div>
            <input type="checkbox" id="select-all" class="form-check-input me-1">
            <label for="select-all">Pilih Semua</label>
        </div>
    </div>

    {{-- Daftar Buku --}}
    @forelse ($bukus as $buku)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 text-center">
                        {{-- Checkbox Bulk Delete --}}
                        <div class="mb-3">
                            <input type="checkbox" name="buku_ids[]" value="{{ $buku->id }}" class="form-check-input sub-check">
                        </div>

                        <i class="bi bi-book text-primary" style="font-size: 4rem;"></i>
                        <div class="mt-2">
                            <span class="badge bg-{{ $buku->kategori == 'Programming' ? 'primary' : ($buku->kategori == 'Database' ? 'success' : ($buku->kategori == 'Web Design' ? 'info' : ($buku->kategori == 'Networking' ? 'warning' : 'danger'))) }}">
                                {{ $buku->kategori }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <h5 class="card-title">
                            <a href="{{ route('buku.show', $buku->id) }}" class="text-decoration-none">
                                {{ $buku->judul }}
                            </a>
                        </h5>
                        
                        <p class="card-text text-muted mb-2">
                            <i class="bi bi-person"></i> {{ $buku->pengarang }} | 
                            <i class="bi bi-building"></i> {{ $buku->penerbit }} | 
                            <i class="bi bi-calendar"></i> {{ $buku->tahun_terbit }}
                        </p>
                        
                        @if ($buku->isbn)
                            <p class="card-text small text-muted mb-1">
                                <i class="bi bi-upc"></i> ISBN: {{ $buku->isbn }}
                            </p>
                        @endif
                        
                        @if ($buku->deskripsi)
                            <p class="card-text">
                                {{ Str::limit($buku->deskripsi, 150) }}
                            </p>
                        @endif
                    </div>
                    
                    <div class="col-md-3 text-end">
                        <h4 class="text-primary mb-2">{{ $buku->harga_format }}</h4>
                        
                        <div class="mb-3">
                            @if ($buku->stok > 0)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Tersedia
                                </span>
                                <div class="text-muted small mt-1">Stok: {{ $buku->stok }} buku</div>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Habis
                                </span>
                            @endif
                        </div>
                        
                        <div class="btn-group-vertical d-grid gap-2">
                            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            {{-- Tombol Hapus: Menggunakan button biasa (Bukan nested form) --}}
                            <button type="button" class="btn btn-sm btn-danger w-100 btn-delete" 
                                    data-id="{{ $buku->id }}" 
                                    data-judul="{{ $buku->judul }}">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Tidak ada data buku
            @isset($kategori) dengan kategori <strong>{{ $kategori }}</strong> @endisset
        </div>
    @endforelse
</form>
<script>
document.getElementById('select-all').addEventListener('change', function () {

    document.querySelectorAll('input[name="buku_ids[]"]').forEach(function(item){

        item.checked = document.getElementById('select-all').checked;

    });

});
</script>

@push('scripts')
<script>
    // bulk delete
    document.getElementById('btn-bulk-delete').addEventListener('click', function() {
        // Ambil semua checkbox yang sedang dicentang oleh user
        let checked = document.querySelectorAll('input[name="buku_ids[]"]:checked');

        // Jika tidak ada buku yang dicentang sama sekali
        if (checked.length == 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Pilih minimal satu buku terlebih dahulu.'
            });
            return;
        }

        // Jika ada yang dicentang, minta konfirmasi hapus massal
        Swal.fire({
            title: 'Konfirmasi Hapus Massal',
            text: `Yakin ingin menghapus ${checked.length} buku yang dipilih sekaligus?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit form bulk delete 
                document.getElementById('bulk-delete-form').submit();
            }
        });
    });

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            let judul = this.getAttribute('data-judul');

            // Minta konfirmasi hapus satu buku spesifik
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Buku "${judul}" akan dihapus secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {

                    let form = document.createElement('form');
                    form.action = `/buku/${id}`;
                    form.method = 'POST';
                    
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
 
@if ($bukus->count() > 0)
    <div class="text-center mt-4">
        <p class="text-muted">
            Menampilkan {{ $bukus->count() }} buku
            @isset($kategori)
                dari kategori <strong>{{ $kategori }}</strong>
            @endisset
        </p>
    </div>
@endif
@endsection