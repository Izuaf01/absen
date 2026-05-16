@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0" style="border-radius:14px;overflow:hidden;">
            <div class="card-body p-0">
                <div style="height:4px;background:linear-gradient(90deg,#6366f1,#818cf8);"></div>
                <div class="d-flex align-items-center gap-3 p-3">
                    <div style="width:48px;height:48px;background:#ede9fe;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-building" style="font-size:1.3rem;color:#6366f1;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.75rem;font-weight:700;color:#0f172a;line-height:1;">{{ $data['total_kelas'] }}</div>
                        <div style="font-size:.78rem;color:#94a3b8;font-weight:500;margin-top:3px;">Total Kelas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0" style="border-radius:14px;overflow:hidden;">
            <div class="card-body p-0">
                <div style="height:4px;background:linear-gradient(90deg,#10b981,#34d399);"></div>
                <div class="d-flex align-items-center gap-3 p-3">
                    <div style="width:48px;height:48px;background:#d1fae5;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-people" style="font-size:1.3rem;color:#059669;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.75rem;font-weight:700;color:#0f172a;line-height:1;">{{ $data['total_siswa'] }}</div>
                        <div style="font-size:.78rem;color:#94a3b8;font-weight:500;margin-top:3px;">Total Siswa</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0" style="border-radius:14px;overflow:hidden;">
            <div class="card-body p-0">
                <div style="height:4px;background:linear-gradient(90deg,#f59e0b,#fbbf24);"></div>
                <div class="d-flex align-items-center gap-3 p-3">
                    <div style="width:48px;height:48px;background:#fef3c7;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-badge" style="font-size:1.3rem;color:#d97706;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.75rem;font-weight:700;color:#0f172a;line-height:1;">{{ $data['total_guru'] }}</div>
                        <div style="font-size:.78rem;color:#94a3b8;font-weight:500;margin-top:3px;">Total Guru</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0" style="border-radius:14px;overflow:hidden;">
            <div class="card-body p-0">
                <div style="height:4px;background:linear-gradient(90deg,#0ea5e9,#38bdf8);"></div>
                <div class="d-flex align-items-center gap-3 p-3">
                    <div style="width:48px;height:48px;background:#e0f2fe;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-clipboard-check" style="font-size:1.3rem;color:#0284c7;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.75rem;font-weight:700;color:#0f172a;line-height:1;">{{ $data['absensi_hari_ini'] }}</div>
                        <div style="font-size:.78rem;color:#94a3b8;font-weight:500;margin-top:3px;">Absensi Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="row g-3">
    <div class="col-md-5">
        <div class="card border-0" style="border-radius:14px;">
            <div class="card-header" style="font-size:.875rem;"><i class="bi bi-lightning-charge me-2" style="color:#6366f1;"></i>Akses Cepat</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.siswa.create') }}" class="btn btn-sm d-flex align-items-center gap-2"
                   style="background:#ede9fe;color:#6366f1;border:none;font-weight:600;border-radius:9px;">
                    <i class="bi bi-person-plus"></i> Tambah Siswa Baru
                </a>
                <a href="{{ route('admin.guru.create') }}" class="btn btn-sm d-flex align-items-center gap-2"
                   style="background:#d1fae5;color:#059669;border:none;font-weight:600;border-radius:9px;">
                    <i class="bi bi-person-plus"></i> Tambah Guru Baru
                </a>
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-sm d-flex align-items-center gap-2"
                   style="background:#fef3c7;color:#d97706;border:none;font-weight:600;border-radius:9px;">
                    <i class="bi bi-calendar-plus"></i> Tambah Jadwal
                </a>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm d-flex align-items-center gap-2"
                   style="background:#e0f2fe;color:#0284c7;border:none;font-weight:600;border-radius:9px;">
                    <i class="bi bi-bar-chart-line"></i> Lihat Laporan Absensi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
