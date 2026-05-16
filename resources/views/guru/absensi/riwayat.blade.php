@extends('layouts.app')
@section('title', 'Riwayat Absensi')

@section('content')
<div class="card border-0 mb-3" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto flex-grow-1">
                <label class="form-label">Jadwal</label>
                <select name="jadwal_id" class="form-select form-select-sm">
                    <option value="">Semua Jadwal</option>
                    @foreach($jadwal as $j)
                    <option value="{{ $j->id }}" {{ request('jadwal_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->hari }} - {{ $j->mataPelajaran->nama }} ({{ $j->kelas->nama }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary" style="border-radius:8px;">Filter</button>
                <a href="{{ route('guru.absensi.riwayat') }}" class="btn btn-sm" style="background:#f1f5f9;color:#475569;border:none;border-radius:8px;">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Mapel</th><th>Status</th><th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absensi as $a)
                @php
                    $colors = ['H'=>['#d1fae5','#059669'],'S'=>['#dbeafe','#1d4ed8'],'I'=>['#fef3c7','#b45309'],'A'=>['#fee2e2','#b91c1c']];
                    $c = $colors[$a->status] ?? ['#f1f5f9','#64748b'];
                    $label = ['H'=>'Hadir','S'=>'Sakit','I'=>'Izin','A'=>'Alpa'][$a->status] ?? '-';
                @endphp
                <tr>
                    <td style="color:#475569;">{{ $a->tanggal->isoFormat('D MMM Y') }}</td>
                    <td style="font-weight:600;color:#0f172a;">{{ $a->siswa->nama }}</td>
                    <td style="color:#64748b;">{{ $a->siswa->kelas->nama }}</td>
                    <td style="color:#64748b;">{{ $a->jadwal->mataPelajaran->nama }}</td>
                    <td>
                        <span class="badge" style="background:{{ $c[0] }};color:{{ $c[1] }};">{{ $label }}</span>
                    </td>
                    <td style="color:#94a3b8;">{{ $a->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5" style="color:#94a3b8;">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($absensi->hasPages())
    <div class="card-footer" style="background:#fafafa;border-top:1px solid #f1f5f9;border-radius:0 0 14px 14px;">{{ $absensi->links() }}</div>
    @endif
</div>
@endsection
