@extends('layouts.app')
@section('title', 'Rekap Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div style="font-size:1rem;font-weight:700;color:#0f172a;">{{ $kelas->nama }}</div>
        <div style="font-size:.8rem;color:#94a3b8;">
            {{ \Carbon\Carbon::createFromDate(null, $request->bulan, 1)->isoFormat('MMMM') }} {{ $request->tahun }}
        </div>
    </div>
    <a href="{{ route('laporan.index') }}" class="btn btn-sm" style="background:#f1f5f9;color:#475569;border:none;border-radius:8px;font-weight:600;">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Siswa</th>
                    <th class="text-center">Hadir</th>
                    <th class="text-center">Sakit</th>
                    <th class="text-center">Izin</th>
                    <th class="text-center">Alpa</th>
                    <th class="text-center">Pertemuan</th>
                    <th>% Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekap as $i => $r)
                @php $persen = $r['total'] > 0 ? round($r['H'] / $r['total'] * 100) : 0; @endphp
                <tr>
                    <td style="color:#94a3b8;">{{ $i + 1 }}</td>
                    <td style="font-weight:600;color:#0f172a;">{{ $r['siswa']->nama }}</td>
                    <td class="text-center">
                        <span class="badge" style="background:#d1fae5;color:#059669;">{{ $r['H'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background:#dbeafe;color:#1d4ed8;">{{ $r['S'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background:#fef3c7;color:#b45309;">{{ $r['I'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background:#fee2e2;color:#b91c1c;">{{ $r['A'] }}</span>
                    </td>
                    <td class="text-center" style="color:#64748b;">{{ $r['total'] }}</td>
                    <td style="min-width:140px;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="flex-grow-1" style="background:#f1f5f9;border-radius:4px;height:6px;overflow:hidden;">
                                <div style="height:100%;width:{{ $persen }}%;border-radius:4px;background:{{ $persen >= 75 ? '#10b981' : ($persen >= 50 ? '#f59e0b' : '#ef4444') }};"></div>
                            </div>
                            <span style="font-size:.78rem;font-weight:700;color:{{ $persen >= 75 ? '#059669' : ($persen >= 50 ? '#d97706' : '#b91c1c') }};min-width:38px;">{{ $persen }}%</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5" style="color:#94a3b8;">Tidak ada data absensi pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
