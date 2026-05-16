<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama')->get();
        return view('laporan.index', compact('kelas'));
    }

    public function rekap(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan'    => 'required|integer|between:1,12',
            'tahun'    => 'required|integer|min:2020',
        ]);

        $kelas  = Kelas::findOrFail($request->kelas_id);
        $siswa  = Siswa::where('kelas_id', $kelas->id)->orderBy('nama')->get();

        $absensi = Absensi::with('jadwal')
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->get()
            ->groupBy('siswa_id');

        $rekap = $siswa->map(function ($s) use ($absensi) {
            $data = $absensi->get($s->id, collect());
            return [
                'siswa' => $s,
                'H'     => $data->where('status', 'H')->count(),
                'S'     => $data->where('status', 'S')->count(),
                'I'     => $data->where('status', 'I')->count(),
                'A'     => $data->where('status', 'A')->count(),
                'total' => $data->count(),
            ];
        });

        return view('laporan.rekap', compact('rekap', 'kelas', 'request'));
    }
}
