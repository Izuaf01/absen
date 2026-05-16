@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary btn-sm fw-semibold" style="border-radius:9px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kelas
    </a>
</div>

<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Jumlah Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $i => $k)
                <tr>
                    <td style="color:#94a3b8;">{{ $i + 1 }}</td>
                    <td style="font-weight:600;color:#0f172a;">{{ $k->nama }}</td>
                    <td style="color:#64748b;">{{ $k->tingkat }}</td>
                    <td style="color:#64748b;">{{ $k->jurusan ?? '-' }}</td>
                    <td>
                        <span class="badge" style="background:#ede9fe;color:#6366f1;">{{ $k->siswa_count }} siswa</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.kelas.edit', $k) }}" class="btn btn-sm me-1"
                           style="background:#fef3c7;color:#b45309;border:none;border-radius:7px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" class="d-inline"
                              onsubmit="return confirm('Hapus kelas {{ $k->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#fee2e2;color:#b91c1c;border:none;border-radius:7px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5" style="color:#94a3b8;">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
