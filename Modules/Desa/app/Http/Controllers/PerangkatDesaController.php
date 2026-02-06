<?php

namespace Modules\Desa\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Desa\Models\PerangkatDesa;

class PerangkatDesaController extends Controller
{
    public function index()
    {
        $perangkat = PerangkatDesa::orderBy('urutan')->get();
        return view('desa::perangkat.index', compact('perangkat'));
    }

    public function create()
    {
        return view('desa::perangkat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gelar' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'niap' => 'nullable|string|max:50',
            'status_jabatan' => 'required|in:definitif,plh,plt,penjabat',
        ]);

        PerangkatDesa::create($request->all());

        return redirect()->route('desa.perangkat.index')->with('success', 'Perangkat Desa berhasil ditambahkan.');
    }

    public function edit(PerangkatDesa $perangkat)
    {
        return view('desa::perangkat.edit', compact('perangkat'));
    }

    public function update(Request $request, PerangkatDesa $perangkat)
    {
        $request->validate([
            'nama_gelar' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'status_jabatan' => 'required|in:definitif,plh,plt,penjabat',
        ]);

        $perangkat->update($request->all());

        return redirect()->route('desa.perangkat.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(PerangkatDesa $perangkat)
    {
        $perangkat->delete();
        return redirect()->route('desa.perangkat.index')->with('success', 'Data berhasil dihapus.');
    }
}
