<div class="card shadow-sm h-100 border-0">
    <div class="card-body">
        <div class="text-center bg-light rounded py-4 mb-3">
            <span class="fs-1">📖</span>
        </div>
        
        <h5 class="card-title fw-bold text-truncate mb-1" title="{{ $buku->judul }}">{{ $buku->judul }}</h5>
        <p class="text-muted mb-2"><small>Oleh: {{ $buku->pengarang }}</small></p>
        
        <div class="mb-3 d-flex gap-1 flex-wrap">
            @if($buku->kategori)
                <span class="badge bg-{{ $buku->kategori->warna ?? 'secondary' }}">
                    {{ $buku->kategori->nama_kategori }}
                </span>
            @endif
            {!! $buku->status_stok_badge !!}
        </div>
        
        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded mb-3">
            <span class="text-primary fw-bold small">Rp {{ number_format($buku->harga, 0, ',', '.') }}</span>
            <span class="text-secondary small">Stok: <strong>{{ $buku->stok }}</strong></span>
        </div>
    </div>
    
    @if($showActions)
        <div class="card-footer bg-white border-top-0 d-flex gap-2 pb-3">
            <a href="/buku/{{ $buku->id }}" class="btn btn-sm btn-primary flex-fill">Detail</a>
            <a href="/buku/{{ $buku->id }}/edit" class="btn btn-sm btn-outline-secondary flex-fill">Edit</a>
        </div>
    @endif
</div>