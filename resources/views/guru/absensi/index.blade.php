@extends('layouts.app')
@section('title', 'Input Absensi')

@section('content')
<div class="row g-3">
    <div class="col-md-5">
        <div class="card border-0" style="border-radius:14px;">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-calendar3" style="color:#6366f1;"></i>
                Pilih Jadwal
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('guru.absensi.create') }}">
                    <div class="mb-3">
                        <label class="form-label">Jadwal Pelajaran</label>
                        <select name="jadwal_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($jadwal as $j)
                            <option value="{{ $j->id }}">
                                {{ $j->hari }} | {{ substr($j->jam_mulai,0,5) }} | {{ $j->mataPelajaran->nama }} - {{ $j->kelas->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ today()->toDateString() }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold" style="border-radius:9px;padding:.65rem;">
                        <i class="bi bi-arrow-right-circle me-2"></i>Lanjut Input Absensi
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card border-0 h-100 d-flex align-items-center justify-content-center" style="border-radius:14px;border:2px dashed #e2e8f0 !important;box-shadow:none !important;">
            <div class="text-center py-5" style="color:#cbd5e1;">
                <i class="bi bi-arrow-left-circle d-block mb-3" style="font-size:2.5rem;"></i>
                <div style="font-size:.875rem;color:#94a3b8;">Pilih jadwal untuk mulai input absensi, atau</div>
                <a href="{{ route('guru.absensi.riwayat') }}" style="font-size:.875rem;color:#6366f1;">lihat riwayat lengkap</a>
            </div>
        </div>
    </div>
</div>
@endsection
