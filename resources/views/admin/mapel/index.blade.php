@extends('layouts.app')
@section('title', 'Mata Pelajaran')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary btn-sm fw-semibold" style="border-radius:9px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Mapel
    </a>
</div>
<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Kode</th><th>Nama</th><th>Guru</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($mapel as $i => $m)
                <tr>
                    <td style="color:#94a3b8;">{{ $i + 1 }}</td>
                    <td>
                        @if($m->kode)
                            <span class="badge" style="background:#ede9fe;color:#6366f1;">{{ $m->kode }}</span>
                        @else
                            <span style="color:#94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="font-weight:600;color:#0f172a;">{{ $m->nama }}</td>
                    <td style="color:#64748b;">{{ $m->guru->nama }}</td>
                    <td>
                        <a href="{{ route('admin.mapel.edit', $m) }}" class="btn btn-sm me-1"
                           style="background:#fef3c7;color:#b45309;border:none;border-radius:7px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.mapel.destroy', $m) }}" class="d-inline"
                              onsubmit="return confirm('Hapus mata pelajaran ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#fee2e2;color:#b91c1c;border:none;border-radius:7px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5" style="color:#94a3b8;">Belum ada mata pelajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
