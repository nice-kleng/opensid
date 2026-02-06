<?php

namespace Modules\Desa\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Desa\Models\WilayahDusun;
use Modules\Desa\Models\WilayahRW;

class WilayahRWController extends Controller
{
    public function index()
    {
        $rw = WilayahRW::with('dusun')->get();
        return view('desa::wilayah.rw.index', compact('rw'));
    }

    public function create()
    {
        $dusun = WilayahDusun::all();
        return view('desa::wilayah.rw.create', compact('dusun'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dusun_id' => 'required|exists:wilayah_dusun,id',
            'no_rw' => 'required|string|max:10',
            'ketua_rw' => 'nullable|string|max:255',
        ]);

        WilayahRW::create($request->all());

        return redirect()->route('desa.wilayah.rw.index')->with('success', 'RW berhasil ditambahkan.');
    }

    public function edit(WilayahRW $rw)
    {
        $dusun = WilayahDusun::all();
        return view('desa::wilayah.rw.edit', compact('rw', 'dusun'));
    }

    public function update(Request $request, WilayahRW $rw)
    {
        $request->validate([
            'dusun_id' => 'required|exists:wilayah_dusun,id',
            'no_rw' => 'required|string|max:10',
            'ketua_rw' => 'nullable|string|max:255',
        ]);

        $rw->update($request->all());

        return redirect()->route('desa.wilayah.rw.index')->with('success', 'RW berhasil diperbarui.');
    }

    public function destroy(WilayahRW $rw)
    {
        $rw->delete();
        return redirect()->route('desa.wilayah.rw.index')->with('success', 'RW berhasil dihapus.');
    }
}
