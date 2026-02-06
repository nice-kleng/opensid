<?php

namespace Modules\Desa\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Desa\Models\WilayahDusun;

class WilayahDusunController extends Controller
{
    public function index()
    {
        $dusun = WilayahDusun::all(); // Scoped by TenantScope
        return view('desa::wilayah.dusun.index', compact('dusun'));
    }

    public function create()
    {
        return view('desa::wilayah.dusun.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dusun' => 'required|string|max:255',
            'kepala_dusun' => 'nullable|string|max:255',
        ]);

        WilayahDusun::create($request->all());

        return redirect()->route('desa.wilayah.dusun.index')->with('success', 'Dusun berhasil ditambahkan.');
    }

    public function edit(WilayahDusun $dusun)
    {
        return view('desa::wilayah.dusun.edit', compact('dusun'));
    }

    public function update(Request $request, WilayahDusun $dusun)
    {
        $request->validate([
            'nama_dusun' => 'required|string|max:255',
            'kepala_dusun' => 'nullable|string|max:255',
        ]);

        $dusun->update($request->all());

        return redirect()->route('desa.wilayah.dusun.index')->with('success', 'Dusun berhasil diperbarui.');
    }

    public function destroy(WilayahDusun $dusun)
    {
        $dusun->delete();
        return redirect()->route('desa.wilayah.dusun.index')->with('success', 'Dusun berhasil dihapus.');
    }
}
