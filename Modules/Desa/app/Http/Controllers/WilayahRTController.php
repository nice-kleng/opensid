<?php

namespace Modules\Desa\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Desa\Models\WilayahRW;
use Modules\Desa\Models\WilayahRT;

class WilayahRTController extends Controller
{
    public function index()
    {
        $rt = WilayahRT::with('rw.dusun')->get();
        return view('desa::wilayah.rt.index', compact('rt'));
    }

    public function create()
    {
        $rw = WilayahRW::with('dusun')->get();
        return view('desa::wilayah.rt.create', compact('rw'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rw_id' => 'required|exists:wilayah_rw,id',
            'no_rt' => 'required|string|max:10',
            'ketua_rt' => 'nullable|string|max:255',
        ]);

        WilayahRT::create($request->all());

        return redirect()->route('desa.wilayah.rt.index')->with('success', 'RT berhasil ditambahkan.');
    }

    public function edit(WilayahRT $rt)
    {
        $rw = WilayahRW::with('dusun')->get();
        return view('desa::wilayah.rt.edit', compact('rt', 'rw'));
    }

    public function update(Request $request, WilayahRT $rt)
    {
        $request->validate([
            'rw_id' => 'required|exists:wilayah_rw,id',
            'no_rt' => 'required|string|max:10',
            'ketua_rt' => 'nullable|string|max:255',
        ]);

        $rt->update($request->all());

        return redirect()->route('desa.wilayah.rt.index')->with('success', 'RT berhasil diperbarui.');
    }

    public function destroy(WilayahRT $rt)
    {
        $rt->delete();
        return redirect()->route('desa.wilayah.rt.index')->with('success', 'RT berhasil dihapus.');
    }
}
