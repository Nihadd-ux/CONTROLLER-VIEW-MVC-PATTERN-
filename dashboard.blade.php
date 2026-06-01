@extends('layouts.app')

@section('title', 'Dashboard Perpustakaan')

@section('content')

    <h2 class="mb-4">Dashboard Perpustakaan</h2>

    {{-- ===== STATISTIK BUKU ===== --}}
    <h5 class="mb-3">Statistik Buku</h5>
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Buku</h6>
                        <h2 class="mb-0">{{ $total_buku }}</h2>
                    </div>
                    <span style="font-size:40px;"></span>
                </div>
                <div class="card-footer">
                    <a href="/buku" class="text-white text-decoration-none">
                        Lihat Semua →
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Buku Tersedia</h6>
                        <h2 class="mb-0">{{ $buku_tersedia }}</h2>
                    </div>
                    <span style="font-size:40px;"></span>
                </div>
                <div class="card-footer">
                    <small>Stok > 0</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Buku Habis</h6>
                        <h2 class="mb-0">{{ $buku_habis }}</h2>
                    </div>
                    <span style="font-size:40px;"></span>
                </div>
                <div class="card-footer">
                    <small>Stok = 0</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== STATISTIK ANGGOTA ===== --}}
    <h5 class="mb-3">Statistik Anggota</h5>
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-info shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Anggota</h6>
                        <h2 class="mb-0">{{ $total_anggota }}</h2>
                    </div>
                    <span style="font-size:40px;"></span>
                </div>
                <div class="card-footer">
                    <a href="/anggota" class="text-white text-decoration-none">
                        Lihat Semua →
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Anggota Aktif</h6>
                        <h2 class="mb-0">{{ $anggota_aktif }}</h2>
                    </div>
                    <span style="font-size:40px;"></span>
                </div>
                <div class="card-footer">
                    <small>Status Aktif</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-secondary shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Anggota Nonaktif</h6>
                        <h2 class="mb-0">{{ $anggota_nonaktif }}</h2>
                    </div>
                    <span style="font-size:40px;"></span>
                </div>
                <div class="card-footer">
                    <small>Status Nonaktif</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== LIST TERBARU ===== --}}
    <div class="row">

        {{-- 5 Buku Terbaru --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    5 Buku Terbaru
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($buku_terbaru as $buku)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $buku->judul }}</strong><br>
                                <small class="text-muted">{{ $buku->pengarang }}</small>
                            </div>
                            {!! $buku->status_stok_badge !!}
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada data buku</li>
                    @endforelse
                </ul>
                <div class="card-footer">
                    <a href="/buku" class="btn btn-sm btn-primary">Lihat Semua Buku</a>
                </div>
            </div>
        </div>

        {{-- 5 Anggota Terbaru --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    👥 5 Anggota Terbaru
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($anggota_terbaru as $anggota)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $anggota->nama }}</strong><br>
                                <small class="text-muted">{{ $anggota->email }}</small>
                            </div>
                            {!! $anggota->status_badge !!}
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada data anggota</li>
                    @endforelse
                </ul>
                <div class="card-footer">
                    <a href="/anggota" class="btn btn-sm btn-info text-white">
                        Lihat Semua Anggota
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- ===== QUICK LINKS ===== --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white">
            🔗 Quick Links
        </div>
        <div class="card-body d-flex gap-3 flex-wrap">
            <a href="/buku" class="btn btn-primary">Data Buku</a>
            <a href="/anggota" class="btn btn-info text-white">Data Anggota</a>
            <a href="/kategori" class="btn btn-success">Kategori</a>
            <a href="/buku/search" class="btn btn-warning">Cari Buku</a>
        </div>
    </div>

@endsection