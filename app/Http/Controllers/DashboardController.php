<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            $data = [
                'total_kelas'  => Kelas::count(),
                'total_siswa'  => Siswa::count(),
                'total_guru'   => Guru::count(),
                'absensi_hari_ini' => Absensi::whereDate('tanggal', today())->count(),
            ];
            return view('dashboard.admin', compact('data'));
        }

        if ($user->hasRole('guru')) {
            $guru = $user->guru;
            $jadwalHariIni = \App\Models\Jadwal::with('kelas', 'mataPelajaran')
                ->whereHas('mataPelajaran', fn($q) => $q->where('guru_id', $guru->id))
                ->where('hari', now()->locale('id')->dayName)
                ->orderBy('jam_mulai')
                ->get();

            return view('dashboard.guru', compact('guru', 'jadwalHariIni'));
        }

        return view('dashboard.default');
    }
}
