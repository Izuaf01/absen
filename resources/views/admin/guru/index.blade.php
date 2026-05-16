@extends('layouts.app')
@section('title', 'Data Guru')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.guru.create') }}" class="btn btn-primary btn-sm fw-semibold" style="border-radius:9px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Guru
    </a>
</div>
<div class="card border-0" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>NIP</th><th>Nama</th><th>JK</th><th>No HP</th><th>Email</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($guru as $i => $g)
                <tr>
                    <td style="color:#94a3b8;">{{ $i + 1 }}</td>
                    <td style="color:#64748b;">{{ $g->nip }}</td>
                    <td style="font-weight:600;color:#0f172a;">{{ $g->nama }}</td>
                    <td>
                        @if($g->jenis_kelamin == 'L')
                            <span class="badge" style="background:#dbeafe;color:#1d4ed8;">L</span>
                        @elseif($g->jenis_kelamin == 'P')
                            <span class="badge" style="background:#fce7f3;color:#be185d;">P</span>
                        @else
                            <span style="color:#94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="color:#64748b;">{{ $g->no_hp ?? '-' }}</td>
                    <td style="color:#64748b;">{{ $g->user->email ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.guru.edit', $g) }}" class="btn btn-sm me-1"
                           style="background:#fef3c7;color:#b45309;border:none;border-radius:7px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.guru.destroy', $g) }}" class="d-inline"
                              onsubmit="return confirm('Hapus guru {{ $g->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="background:#fee2e2;color:#b91c1c;border:none;border-radius:7px;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:#94a3b8;">Belum ada data guru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
