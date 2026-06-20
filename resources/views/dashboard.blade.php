@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Statistik')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat 1 -->
    <div class="col-xl-3 col-md-6 fade-in-up">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-card-value">{{ $totalBarang }}</div>
                    <div class="stat-card-label">Total Barang</div>
                </div>
                <div class="stat-card-icon purple">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <div class="stat-card-change up">
                Tercatat di sistem
            </div>
        </div>
    </div>
    <!-- Stat 2 -->
    <div class="col-xl-3 col-md-6 fade-in-up">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-card-value">{{ $sedangDipinjam }}</div>
                    <div class="stat-card-label">Sedang Dipinjam</div>
                </div>
                <div class="stat-card-icon blue">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="stat-card-change up">
                Aktif saat ini
            </div>
        </div>
    </div>
    <!-- Stat 3 -->
    <div class="col-xl-3 col-md-6 fade-in-up">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-card-value">{{ $tersedia }}</div>
                    <div class="stat-card-label">Tersedia</div>
                </div>
                <div class="stat-card-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
            <div class="stat-card-change up">
                Siap digunakan
            </div>
        </div>
    </div>
    <!-- Stat 4 -->
    <div class="col-xl-3 col-md-6 fade-in-up">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-card-value">{{ $pending }}</div>
                    <div class="stat-card-label">Pending Persetujuan</div>
                </div>
                <div class="stat-card-icon orange">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="stat-card-change down">
                Perlu ditinjau segera
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart Column -->
    <div class="col-xl-8 col-lg-7 fade-in-up">
        <div class="glass-card">
            <div class="glass-card-header">
                <h5><i class="bi bi-bar-chart-line-fill"></i> Tren Aktivitas Peminjaman</h5>
                <span class="badge bg-purple-light text-primary-light" style="font-size: 11px; background: rgba(124, 58, 237, 0.15)">Tahun 2026</span>
            </div>
            <div class="glass-card-body">
                <div class="chart-wrapper">
                    <canvas id="borrowingChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links / Recent Activity -->
    <div class="col-xl-4 col-lg-5 fade-in-up">
        <div class="glass-card h-100">
            <div class="glass-card-header">
                <h5><i class="bi bi-lightning-fill"></i> Aksi Cepat</h5>
            </div>
            <div class="glass-card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('peminjaman.create') }}" class="btn-primary-gradient text-center py-3">
                        <i class="bi bi-plus-lg me-2"></i> Ajukan Peminjaman
                    </a>
                    <a href="{{ route('barang.index') }}" class="btn-outline-purple text-center py-3">
                        <i class="bi bi-search me-2"></i> Telusuri Barang
                    </a>
                </div>

                <hr class="my-4" style="border-color: var(--border-color)">

                <h6 class="mb-3 text-secondary fw-semibold" style="font-size: 13px;">Statistik Singkat User</h6>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted" style="font-size: 13px;">Peminjaman Anda</span>
                    <span class="text-primary-light fw-bold" style="font-size: 13px;">{{ auth()->check() ? auth()->user()->peminjamans()->whereIn('status', ['pending', 'disetujui'])->count() : 0 }} Aktif</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="text-muted" style="font-size: 13px;">Batas Maksimal Pinjam</span>
                    <span class="text-secondary" style="font-size: 13px;">5 Barang</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 fade-in-up">
    <!-- Recent Activity Table -->
    <div class="col-12">
        <div class="glass-card">
            <div class="glass-card-header">
                <h5><i class="bi bi-clock-history"></i> Aktivitas Terbaru</h5>
                <a href="{{ route('peminjaman.index') }}" class="text-primary-light fs-13">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="glass-card-body p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aktivitasTerbaru as $akt)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded bg-primary-light" style="width: 32px; height: 32px; display:flex; align-items:center; justify-content:center; background: rgba(124, 58, 237, 0.15); color: var(--primary-light)">
                                            @if($akt->barang->kategori == 'Elektronik')
                                                <i class="bi bi-laptop"></i>
                                            @elseif($akt->barang->kategori == 'Kamera')
                                                <i class="bi bi-camera"></i>
                                            @elseif($akt->barang->kategori == 'Kendaraan')
                                                <i class="bi bi-bicycle"></i>
                                            @else
                                                <i class="bi bi-box"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="text-primary-light fw-semibold">{{ $akt->barang->nama }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $akt->user->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($akt->tgl_pinjam)->translatedFormat('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($akt->tgl_kembali)->translatedFormat('d M Y') }}</td>
                                <td>
                                    <span class="badge-status {{ strtolower($akt->status) }}">{{ ucfirst($akt->status) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('borrowingChart').getContext('2d');
        
        // Purple & Indigo Gradient setup
        const primaryGrad = ctx.createLinearGradient(0, 0, 0, 300);
        primaryGrad.addColorStop(0, 'rgba(124, 58, 237, 0.6)');
        primaryGrad.addColorStop(1, 'rgba(124, 58, 237, 0.05)');

        const secondaryGrad = ctx.createLinearGradient(0, 0, 0, 300);
        secondaryGrad.addColorStop(0, 'rgba(99, 102, 241, 0.6)');
        secondaryGrad.addColorStop(1, 'rgba(99, 102, 241, 0.05)');

        const data = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [
                {
                    label: 'Peminjaman Disetujui',
                    data: [15, 25, 32, 28, 45, 60],
                    borderColor: '#7c3aed',
                    backgroundColor: primaryGrad,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointBackgroundColor: '#a78bfa',
                    pointHoverRadius: 7
                },
                {
                    label: 'Barang Dikembalikan',
                    data: [12, 20, 30, 25, 38, 52],
                    borderColor: '#6366f1',
                    backgroundColor: secondaryGrad,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointBackgroundColor: '#818cf8',
                    pointHoverRadius: 7
                }
            ]
        };

        const config = {
            type: 'line',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#94a3b8',
                            font: {
                                family: 'Inter',
                                size: 12
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'Inter'
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                family: 'Inter'
                            }
                        }
                    }
                }
            }
        };

        new Chart(ctx, config);
    });
</script>
@endpush
