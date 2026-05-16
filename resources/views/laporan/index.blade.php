@extends('layouts.app')
@section('title', 'Laporan Absensi')

@section('content')
<div style="max-width:480px;">
    <div class="card border-0" style="border-radius:14px;">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-funnel" style="color:#6366f1;"></i>
            Filter Laporan
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.rekap') }}">
                <div class="mb-3">
                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col">
                        <label class="form-label">Bulan <span class="text-danger">*</span></label>
                        <select name="bulan" class="form-select" required>
                            @foreach(range(1,12) as $b)
                            <option value="{{ $b }}" {{ now()->month == $b ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::createFromDate(null, $b, 1)->isoFormat('MMMM') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="number" name="tahun" class="form-control" value="{{ now()->year }}" min="2020" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold" style="border-radius:9px;padding:.65rem;">
                    <i class="bi bi-bar-chart-line me-2"></i>Tampilkan Laporan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
