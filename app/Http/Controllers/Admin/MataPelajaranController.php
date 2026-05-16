<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::with('guru')->orderBy('nama')->get();
        return view('admin.mapel.index', compact('mapel'));
    }

    public function create()
    {
        $guru = Guru::orderBy('nama')->get();
        return view('admin.mapel.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'kode'    => 'nullable|string|max:20|unique:mata_pelajaran',
            'guru_id' => 'required|exists:guru,id',
        ]);

        MataPelajaran::create($request->only('nama', 'kode', 'guru_id'));

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel)
    {
        $guru = Guru::orderBy('nama')->get();
        return view('admin.mapel.edit', compact('mapel', 'guru'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'kode'    => 'nullable|string|max:20|unique:mata_pelajaran,kode,' . $mapel->id,
            'guru_id' => 'required|exists:guru,id',
        ]);

        $mapel->update($request->only('nama', 'kode', 'guru_id'));

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diupdate.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
