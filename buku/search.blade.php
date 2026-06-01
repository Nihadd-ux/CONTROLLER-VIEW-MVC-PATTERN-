@extends('layouts.app')

@section('title', 'Cari Buku')

@section('content')

    <h2 class="mb-4">Pencarian & Filter Buku</h2>

    {{-- Form Search --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="/buku/search">
                <div class="row g-3">

                    {{-- Keyword --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Kata Kunci</label>
                        <input type="text" name="keyword" class="form-control" placeholder="Judul, pengarang, penerbit..."
                            value="{{ request('keyword') }}">
                    </div>

                    {{-- Filter Kategori --}}
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="">Semua</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Tahun --}}
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Tahun</label>
                        <select name="tahun" class="form-select">
                            <option value="">Semua</option>
                            @foreach($tahuns as $tahun)
                                <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Ketersediaan --}}
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Ketersediaan</label>
                        <select name="ketersediaan" class="form-select">
                            <option value="">Semua</option>
                            <option value="tersedia" {{ request('ketersediaan') == 'tersedia' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="habis" {{ request('ketersediaan') == 'habis' ? 'selected' : '' }}>
                                Habis
                            </option>
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Cari
                        </button>
                        <a href="/buku/search" class="btn btn-secondary w-100">
                            X
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Hasil Pencarian --}}
    <p class="text-muted mb-3">
        Ditemukan <strong>{{ $bukus->count() }}</strong> buku
    </p>

    <div class="row">
        @forelse($bukus as $buku)
            <div class="col-md-3 mb-4">
                {{-- Pakai BukuCard Component --}}
                <x-buku-card :buku="$buku" :show-actions="true" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">
                    Tidak ada buku yang sesuai dengan filter yang dipilih.
                </div>
            </div>
        @endforelse
    </div>

@endsection