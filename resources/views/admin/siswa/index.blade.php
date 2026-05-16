@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <form method="GET" class="d-flex gap-2">
        <select name="kelas_id" class="form-select form-select-sm" style="width:180px;" onchange="this.form.submit()">
            <option value="">Semua Kelas</option>
            @foreach($kelas as $k)
            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary btn-sm fw-semibold" style="border-radius:9px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Siswa
    </a>
</div>

<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>JK</th><th>No HP</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $s)
                <tr>
                    <td style="color:#94a3b8;">{{ $siswa->firstItem() + $loop->index }}</td>
                    <td style="color:#64748b;">{{ $s->nis }}</td>
                    <td style="font-weight:600;color:#0f172a;">{{ $s->nama }}</td>
                    <td style="color:#64748b;">{{ $s->kelas->nama }}</td>
                    <td>
                        @if($s->jenis_kelamin == 'L')
                            <span class="badge" style="background:#dbeafe;color:#1d4ed8;">L</span>
                        @elseif($s->jenis_kelamin == 'P')
                            <span class="badge" style="background:#fce7f3;color:#be185d;">P</span>
                        @else
                            <span style="color:#94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="color:#64748b;">{{ $s->no_hp ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.siswa.edit', $s) }}" class="btn btn-sm me-1"
                           style="background:#fef3c7;color:#b45309;border:none;border-radius:7px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}" class="d-inline"
                              onsubmit="return confirm('Hapus siswa {{ $s->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#fee2e2;color:#b91c1c;border:none;border-radius:7px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:#94a3b8;">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($siswa->hasPages())
    <div class="card-footer" style="background:#fafafa;border-top:1px solid #f1f5f9;border-radius:0 0 14px 14px;">{{ $siswa->links() }}</div>
    @endif
</div>
@endsection
