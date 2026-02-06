<?php

namespace Modules\Desa\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Desa\Models\LembagaDesa;

class LembagaDesaController extends Controller
{
    public function index()
    {
        $lembaga = LembagaDesa::all();
        return view('desa::lembaga.index', compact('lembaga'));
    }

    public function create()
    {
        return view('desa::lembaga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'ketua' => 'nullable|string|max:255',
        ]);

        LembagaDesa::create($request->all());

        return redirect()->route('desa.lembaga.index')->with('success', 'Lembaga berhasil ditambahkan.');
    }

    public function edit(LembagaDesa $lembaga)
    {
        return view('desa::lembaga.edit', compact('lembaga'));
    }

    public function update(Request $request, LembagaDesa $lembaga)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:255',
        ]);

        $lembaga->update($request->all());

        return redirect()->route('desa.lembaga.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(LembagaDesa $lembaga)
    {
        $lembaga->delete();
        return redirect()->route('desa.lembaga.index')->with('success', 'Data berhasil dihapus.');
    }
}
