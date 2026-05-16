<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        $query = Jadwal::with(['kelas', 'mataPelajaran'])
            ->orderBy('hari')
            ->orderBy('jam_mulai');

        if ($guru) {
            $query->whereHas('mataPelajaran', fn($q) => $q->where('guru_id', $guru->id));
        }

        $jadwal = $query->get();

        return view('guru.absensi.index', compact('jadwal'));
    }

    public function create(Request $request)
    {
        $guru = Auth::user()->guru;

        $query = Jadwal::with(['kelas', 'mataPelajaran']);
        if ($guru) {
            $query->whereHas('mataPelajaran', fn($q) => $q->where('guru_id', $guru->id));
        }
        $jadwal = $query->findOrFail($request->jadwal_id);

        $tanggal = $request->tanggal ?? today()->toDateString();
        $siswa   = Siswa::where('kelas_id', $jadwal->kelas_id)->orderBy('nama')->get();

        $absensiAda = Absensi::where('jadwal_id', $jadwal->id)
            ->where('tanggal', $tanggal)
            ->pluck('status', 'siswa_id');

        return view('guru.absensi.create', compact('jadwal', 'tanggal', 'siswa', 'absensiAda'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id'  => 'required|exists:jadwal,id',
            'tanggal'    => 'required|date',
            'absensi'    => 'required|array',
            'absensi.*'  => 'required|in:H,S,I,A',
        ]);

        foreach ($request->absensi as $siswaId => $status) {
            Absensi::updateOrCreate(
                ['siswa_id' => $siswaId, 'jadwal_id' => $request->jadwal_id, 'tanggal' => $request->tanggal],
                ['status' => $status, 'keterangan' => $request->keterangan[$siswaId] ?? null]
            );
        }

        return redirect()->route('guru.absensi.index')->with('success', 'Absensi berhasil disimpan.');
    }

    public function riwayat(Request $request)
    {
        $guru = Auth::user()->guru;

        $jadwalQuery = Jadwal::with('kelas', 'mataPelajaran');
        if ($guru) {
            $jadwalQuery->whereHas('mataPelajaran', fn($q) => $q->where('guru_id', $guru->id));
        }
        $jadwal = $jadwalQuery->get();

        $query = Absensi::with(['siswa.kelas', 'jadwal.mataPelajaran']);
        if ($guru) {
            $query->whereHas('jadwal.mataPelajaran', fn($q) => $q->where('guru_id', $guru->id));
        }

        if ($request->filled('jadwal_id')) {
            $query->where('jadwal_id', $request->jadwal_id);
        }
        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        $absensi = $query->orderByDesc('tanggal')->paginate(30)->withQueryString();

        return view('guru.absensi.riwayat', compact('absensi', 'jadwal'));
    }
}
