<div class="card shadow-sm h-100">
    <div class="card-body">

        {{-- Cover / Icon --}}
        <div class="text-center mb-3">
            <span style="font-size: 48px;"></span>
        </div>

        {{-- Badge Kategori --}}
        <div class="mb-2">
            <span class="badge bg-secondary">{{ $buku->kategori }}</span>
        </div>

        {{-- Judul --}}
        <h6 class="card-title fw-bold">{{ $buku->judul }}</h6>

        {{-- Pengarang --}}
        <p class="text-muted mb-1">
            <small>{{ $buku->pengarang }}</small>
        </p>

        {{-- Penerbit --}}
        <p class="text-muted mb-1">
            <small>{{ $buku->penerbit }}</small>
        </p>

        {{-- Harga --}}
        <p class="fw-bold text-success mb-1">
            {{ $buku->harga_format }}
        </p>

        {{-- Stok --}}
        <p class="mb-2">
            Stok: <strong>{{ $buku->stok }}</strong>
        </p>

        {{-- Status Ketersediaan --}}
        <div class="mb-2">
            {!! $buku->status_stok_badge !!}
        </div>

    </div>

    {{-- Button Actions --}}
    @if($showActions)
        <div class="card-footer d-flex gap-2">
            <a href="/buku/{{ $buku->id }}" class="btn btn-primary btn-sm flex-fill">
                Detail
            </a>
            <a href="/buku/{{ $buku->id }}/edit" class="btn btn-warning btn-sm flex-fill">
                Edit
            </a>
        </div>
    @endif
</div>