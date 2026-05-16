@extends('layouts.app')
@section('title', 'Dashboard Guru')

@section('content')
<div class="card border-0 mb-4" style="border-radius:14px;overflow:hidden;background:linear-gradient(135deg,#1e293b,#1e3a5f);">
    <div class="card-body d-flex align-items-center gap-3 p-4">
        <div style="width:52px;height:52px;background:linear-gradient(135deg,#6366f1,#818cf8);border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-person-badge" style="font-size:1.4rem;color:#fff;"></i>
        </div>
        <div>
            <div style="font-size:1.05rem;font-weight:700;color:#fff;">Selamat datang, {{ $guru->nama }}</div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.5);margin-top:2px;">NIP: {{ $guru->nip }}</div>
        </div>
    </div>
</div>

<div class="card border-0" style="border-radius:14px;">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-calendar3" style="color:#6366f1;"></i>
        Jadwal Hari Ini
    </div>
    <div class="card-body p-0">
        @forelse($jadwalHariIni as $jadwal)
        <div class="d-flex align-items-center justify-content-between px-4 py-3" style="border-bottom:1px solid #f1f5f9;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:42px;height:42px;background:#ede9fe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-journal-bookmark" style="color:#6366f1;"></i>
                </div>
                <div>
                    <div style="font-weight:600;color:#0f172a;font-size:.9rem;">{{ $jadwal->mataPelajaran->nama }}</div>
                    <div style="font-size:.78rem;color:#94a3b8;margin-top:2px;">{{ $jadwal->kelas->nama }} &bull; {{ substr($jadwal->jam_mulai, 0, 5) }} &ndash; {{ substr($jadwal->jam_selesai, 0, 5) }}</div>
                </div>
            </div>
            <a href="{{ route('guru.absensi.create', ['jadwal_id' => $jadwal->id, 'tanggal' => today()->toDateString()]) }}"
               class="btn btn-sm fw-semibold"
               style="background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;border:none;border-radius:9px;white-space:nowrap;">
                <i class="bi bi-clipboard-check me-1"></i>Input Absensi
            </a>
        </div>
        @empty
        <div class="text-center py-5" style="color:#94a3b8;">
            <i class="bi bi-calendar-x d-block mb-2" style="font-size:2rem;"></i>
            <div style="font-size:.875rem;">Tidak ada jadwal hari ini.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
