@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('page_title', 'Katalog Barang')

@section('content')
<form action="{{ route('barang.index') }}" method="GET" class="filter-bar fade-in-up" id="filterForm">
    <input type="hidden" name="kategori" id="kategoriInput" value="{{ request('kategori', 'Semua') }}">
    <div class="search-input">
        <i class="bi bi-search"></i>
        <input type="text" name="search" placeholder="Cari nama barang..." value="{{ request('search') }}" onchange="document.getElementById('filterForm').submit()">
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="filter-btn {{ request('kategori', 'Semua') == 'Semua' ? 'active' : '' }}" onclick="setKategori('Semua')">Semua</button>
        <button type="button" class="filter-btn {{ request('kategori') == 'Elektronik' ? 'active' : '' }}" onclick="setKategori('Elektronik')">Elektronik</button>
        <button type="button" class="filter-btn {{ request('kategori') == 'Kamera' ? 'active' : '' }}" onclick="setKategori('Kamera')">Kamera</button>
        <button type="button" class="filter-btn {{ request('kategori') == 'Kendaraan' ? 'active' : '' }}" onclick="setKategori('Kendaraan')">Kendaraan</button>
    </div>
</form>

<div class="row g-4 mt-2">
    @forelse($barangs as $barang)
    <div class="col-xl-3 col-lg-4 col-md-6 fade-in-up">
        <div class="item-card">
            <div class="item-card-img" style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.15), rgba(99, 102, 241, 0.15))">
                @if($barang->kategori == 'Elektronik')
                    <i class="bi bi-laptop"></i>
                @elseif($barang->kategori == 'Kamera')
                    <i class="bi bi-camera"></i>
                @elseif($barang->kategori == 'Kendaraan')
                    <i class="bi bi-bicycle"></i>
                @else
                    <i class="bi bi-box"></i>
                @endif
            </div>
            <div class="item-card-body">
                <div class="item-card-category">{{ $barang->kategori }}</div>
                <h5 class="item-card-title">{{ $barang->nama }}</h5>
                <p class="item-card-desc">{{ $barang->deskripsi }}</p>
                <div class="item-card-footer">
                    <div class="item-card-stock">
                        Stok: <span>{{ $barang->stok }} Unit</span>
                    </div>
                    <span class="badge-status {{ strtolower($barang->status) }}">{{ ucfirst($barang->status) }}</span>
                </div>
                <div class="d-grid mt-3">
                    @if($barang->status == 'tersedia' && $barang->stok > 0)
                        <a href="{{ route('peminjaman.create', ['barang_id' => $barang->id]) }}" class="btn-primary-gradient text-center py-2 btn-sm">
                            Pinjam Sekarang
                        </a>
                    @else
                        <button class="btn btn-secondary py-2 btn-sm text-muted" disabled style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--border-color)">
                            Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 py-5 text-center">
        <div class="empty-state">
            <i class="bi bi-box-seam"></i>
            <h5>Barang Tidak Ditemukan</h5>
            <p>Silakan gunakan kata kunci atau kategori yang berbeda.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Custom Pagination Link Renderer -->
<div class="fade-in-up mt-4">
    <div class="d-flex justify-content-center">
        {{ $barangs->appends(request()->input())->links('pagination::bootstrap-5') }}
    </div>
</div>

@push('scripts')
<script>
    function setKategori(val) {
        document.getElementById('kategoriInput').value = val;
        document.getElementById('filterForm').submit();
    }
</script>
@endpush
@endsection
