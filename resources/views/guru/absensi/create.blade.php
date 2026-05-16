@extends('layouts.app')
@section('title', 'Input Absensi')

@section('content')
{{-- Info strip --}}
<div class="card border-0 mb-3" style="border-radius:14px;background:linear-gradient(135deg,#1e293b,#1e3a5f);">
    <div class="card-body py-3 d-flex flex-wrap gap-4">
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.05rem;">Kelas</div>
            <div style="font-weight:700;color:#fff;font-size:.9rem;">{{ $jadwal->kelas->nama }}</div>
        </div>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.05rem;">Mata Pelajaran</div>
            <div style="font-weight:700;color:#fff;font-size:.9rem;">{{ $jadwal->mataPelajaran->nama }}</div>
        </div>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.05rem;">Waktu</div>
            <div style="font-weight:700;color:#fff;font-size:.9rem;">{{ $jadwal->hari }}, {{ substr($jadwal->jam_mulai,0,5) }}&ndash;{{ substr($jadwal->jam_selesai,0,5) }}</div>
        </div>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.05rem;">Tanggal</div>
            <div style="font-weight:700;color:#fff;font-size:.9rem;">{{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM Y') }}</div>
        </div>
    </div>
</div>

<div class="card border-0" style="border-radius:14px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2" style="color:#6366f1;"></i>Daftar Siswa &mdash; {{ $siswa->count() }} orang</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm fw-semibold" onclick="setAll('H')"
                    style="background:#d1fae5;color:#059669;border:none;border-radius:7px;">Semua Hadir</button>
            <button type="button" class="btn btn-sm fw-semibold" onclick="setAll('A')"
                    style="background:#fee2e2;color:#b91c1c;border:none;border-radius:7px;">Semua Alpa</button>
        </div>
    </div>
    <form method="POST" action="{{ route('guru.absensi.store') }}">
        @csrf
        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width:40px;">#</th>
                        <th>Nama Siswa</th>
                        <th class="text-center"><span class="badge" style="background:#d1fae5;color:#059669;padding:.3rem .6rem;">H</span></th>
                        <th class="text-center"><span class="badge" style="background:#dbeafe;color:#1d4ed8;padding:.3rem .6rem;">S</span></th>
                        <th class="text-center"><span class="badge" style="background:#fef3c7;color:#b45309;padding:.3rem .6rem;">I</span></th>
                        <th class="text-center"><span class="badge" style="background:#fee2e2;color:#b91c1c;padding:.3rem .6rem;">A</span></th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswa as $i => $s)
                    @php $statusAda = $absensiAda->get($s->id, 'H'); @endphp
                    <tr>
                        <td style="color:#94a3b8;">{{ $i + 1 }}</td>
                        <td style="font-weight:600;color:#0f172a;">{{ $s->nama }}</td>
                        @foreach(['H','S','I','A'] as $st)
                        <td class="text-center">
                            <input type="radio" name="absensi[{{ $s->id }}]" value="{{ $st }}"
                                   class="form-check-input"
                                   {{ $statusAda == $st ? 'checked' : '' }} required>
                        </td>
                        @endforeach
                        <td>
                            <input type="text" name="keterangan[{{ $s->id }}]" class="form-control form-control-sm"
                                   placeholder="Opsional" style="min-width:120px;border-radius:7px;">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex gap-2" style="background:#fafafa;border-top:1px solid #f1f5f9;border-radius:0 0 14px 14px;">
            <button type="submit" class="btn btn-primary fw-semibold" style="border-radius:9px;">
                <i class="bi bi-save me-1"></i>Simpan Absensi
            </button>
            <a href="{{ route('guru.absensi.index') }}" class="btn fw-semibold" style="background:#f1f5f9;color:#475569;border:none;border-radius:9px;">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function setAll(status) {
    document.querySelectorAll('input[type=radio][value="' + status + '"]').forEach(r => r.checked = true);
}
</script>
@endpush
