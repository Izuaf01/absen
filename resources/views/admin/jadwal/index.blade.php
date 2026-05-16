@extends('layouts.app')
@section('title', 'Jadwal Pelajaran')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm fw-semibold" style="border-radius:9px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Jadwal
    </a>
</div>
<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Hari</th><th>Jam</th><th>Kelas</th><th>Mata Pelajaran</th><th>Guru</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($jadwal as $i => $j)
                @php
                    $hariColor = ['Senin'=>'#dbeafe','Selasa'=>'#d1fae5','Rabu'=>'#ede9fe','Kamis'=>'#fef3c7','Jumat'=>'#fee2e2','Sabtu'=>'#e0f2fe'];
                    $hariFg = ['Senin'=>'#1d4ed8','Selasa'=>'#059669','Rabu'=>'#6366f1','Kamis'=>'#b45309','Jumat'=>'#b91c1c','Sabtu'=>'#0284c7'];
                    $bg = $hariColor[$j->hari] ?? '#f1f5f9';
                    $fg = $hariFg[$j->hari] ?? '#475569';
                @endphp
                <tr>
                    <td style="color:#94a3b8;">{{ $i + 1 }}</td>
                    <td><span class="badge" style="background:{{ $bg }};color:{{ $fg }};">{{ $j->hari }}</span></td>
                    <td style="color:#64748b;font-size:.82rem;">{{ substr($j->jam_mulai, 0, 5) }} &ndash; {{ substr($j->jam_selesai, 0, 5) }}</td>
                    <td style="color:#64748b;">{{ $j->kelas->nama }}</td>
                    <td style="font-weight:600;color:#0f172a;">{{ $j->mataPelajaran->nama }}</td>
                    <td style="color:#64748b;">{{ $j->mataPelajaran->guru->nama }}</td>
                    <td>
                        <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-sm me-1"
                           style="background:#fef3c7;color:#b45309;border:none;border-radius:7px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" class="d-inline"
                              onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#fee2e2;color:#b91c1c;border:none;border-radius:7px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:#94a3b8;">Belum ada jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
