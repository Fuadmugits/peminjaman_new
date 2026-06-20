@extends('layouts.app')

@section('title', 'Form Peminjaman')
@section('page_title', 'Ajukan Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 fade-in-up">
        <div class="glass-card">
            <div class="glass-card-header">
                <h5><i class="bi bi-file-earmark-plus-fill"></i> Formulir Pengajuan</h5>
            </div>
            <div class="glass-card-body">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 text-white mb-4" style="background: rgba(239, 68, 68, 0.2); font-size: 13px;">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="form-group-custom">
                        <label for="barang_id">Pilih Barang</label>
                        <select class="form-select" id="barang_id" name="barang_id" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ (request('barang_id') == $barang->id || old('barang_id') == $barang->id) ? 'selected' : '' }}>
                                    {{ $barang->nama }} (Tersedia: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <label for="tgl_pinjam">Tanggal Mulai Pinjam</label>
                                <input type="date" class="form-control" id="tgl_pinjam" name="tgl_pinjam" required value="{{ old('tgl_pinjam', date('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-custom">
                                <label for="tgl_kembali">Tanggal Pengembalian</label>
                                <input type="date" class="form-control" id="tgl_kembali" name="tgl_kembali" required value="{{ old('tgl_kembali', date('Y-m-d', strtotime('+7 days'))) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label for="keperluan">Tujuan / Keperluan Pinjam</label>
                        <textarea class="form-control" id="keperluan" name="keperluan" placeholder="Jelaskan secara detail tujuan penggunaan barang..." required>{{ old('keperluan') }}</textarea>
                    </div>

                    <!-- Dynamic preview area -->
                    <div class="info-preview mb-4">
                        <div class="info-preview-title">
                            <i class="bi bi-info-circle-fill"></i> Estimasi & Ringkasan Peminjaman
                        </div>
                        <div class="info-preview-row">
                            <span class="label">Durasi Pinjam:</span>
                            <span class="value" id="durasiVal">7 Hari</span>
                        </div>
                        <div class="info-preview-row">
                            <span class="label">Batas Keterlambatan:</span>
                            <span class="value text-warning">Maksimal 1 Hari</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-purple border-0">Kembali</a>
                        <button type="submit" class="btn-primary-gradient" style="width: auto;">
                            Kirim Permohonan <i class="bi bi-send ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tglPinjam = document.getElementById('tgl_pinjam');
        const tglKembali = document.getElementById('tgl_kembali');
        const durasiVal = document.getElementById('durasiVal');

        function hitungDurasi() {
            if (tglPinjam.value && tglKembali.value) {
                const date1 = new Date(tglPinjam.value);
                const date2 = new Date(tglKembali.value);
                const diffTime = Math.abs(date2 - date1);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                durasiVal.textContent = diffDays + ' Hari';
            }
        }

        tglPinjam.addEventListener('change', hitungDurasi);
        tglKembali.addEventListener('change', hitungDurasi);
    });
</script>
@endpush
