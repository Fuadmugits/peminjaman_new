@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('page_title', 'Riwayat Peminjaman')

@section('content')
<form action="{{ route('peminjaman.index') }}" method="GET" class="filter-bar fade-in-up" id="filterForm">
    <input type="hidden" name="status" id="statusInput" value="{{ request('status', 'Semua') }}">
    <div class="search-input">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Cari riwayat peminjaman..." disabled style="opacity: 0.5;">
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="filter-btn {{ request('status', 'Semua') == 'Semua' ? 'active' : '' }}" onclick="setStatus('Semua')">Semua</button>
        <button type="button" class="filter-btn {{ request('status') == 'Pending' ? 'active' : '' }}" onclick="setStatus('Pending')">Pending</button>
        <button type="button" class="filter-btn {{ request('status') == 'Disetujui' ? 'active' : '' }}" onclick="setStatus('Disetujui')">Disetujui</button>
        <button type="button" class="filter-btn {{ request('status') == 'Ditolak' ? 'active' : '' }}" onclick="setStatus('Ditolak')">Ditolak</button>
        <button type="button" class="filter-btn {{ request('status') == 'Dikembalikan' ? 'active' : '' }}" onclick="setStatus('Dikembalikan')">Selesai</button>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success border-0 text-white fade-in-up mb-4" style="background: rgba(16, 185, 129, 0.2); font-size: 14px;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="row mt-2 fade-in-up">
    <div class="col-12">
        <div class="glass-card">
            <div class="glass-card-header">
                <h5><i class="bi bi-clock-history"></i> Daftar Peminjaman</h5>
            </div>
            <div class="glass-card-body p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamans as $index => $pinjam)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="text-primary-light fw-semibold">{{ $pinjam->barang->nama }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->translatedFormat('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_kembali)->translatedFormat('d M Y') }}</td>
                                <td><span class="badge-status {{ strtolower($pinjam->status) }}">{{ ucfirst($pinjam->status) }}</span></td>
                                <td class="text-end">
                                    <button class="btn-outline-purple btn-sm-action" data-bs-toggle="modal" data-bs-target="#detailModal{{ $pinjam->id }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Details Generator -->
@foreach($peminjamans as $pinjam)
<div class="modal fade" id="detailModal{{ $pinjam->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-info-circle-fill text-primary-light"></i> Rincian Peminjaman #PB-0{{ $pinjam->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <span class="badge-status {{ strtolower($pinjam->status) }}">{{ ucfirst($pinjam->status) }}</span>
                </div>
                <div class="info-preview">
                    <div class="info-preview-row">
                        <span class="label">Nama Barang:</span>
                        <span class="value">{{ $pinjam->barang->nama }}</span>
                    </div>
                    <div class="info-preview-row">
                        <span class="label">Peminjam:</span>
                        <span class="value">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="info-preview-row">
                        <span class="label">Tanggal Pinjam:</span>
                        <span class="value">{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="info-preview-row">
                        <span class="label">Rencana Kembali:</span>
                        <span class="value">{{ \Carbon\Carbon::parse($pinjam->tgl_kembali)->translatedFormat('d F Y') }}</span>
                    </div>
                    <hr style="border-color: var(--border-color)">
                    <div class="info-preview-row">
                        <span class="label">Catatan Keperluan:</span>
                        <span class="value">{{ $pinjam->keperluan }}</span>
                    </div>
                    @if($pinjam->status == 'ditolak')
                    <div class="info-preview-row mt-2">
                        <span class="label">Alasan Penolakan:</span>
                        <span class="value text-danger fw-semibold">{{ $pinjam->alasan_penolakan ?? 'Stok tidak tersedia' }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-purple border-0" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@push('scripts')
<script>
    function setStatus(val) {
        document.getElementById('statusInput').value = val;
        document.getElementById('filterForm').submit();
    }
</script>
@endpush
@endsection
