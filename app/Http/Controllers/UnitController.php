<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::orderBy('id', 'asc')->get();
        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:100',
            'tipe_ps' => 'required|string|max:50',
            'harga_per_jam' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipakai'
        ]);

        Unit::create([
            'nama_unit' => $request->nama_unit,
            'tipe_ps' => $request->tipe_ps,
            'harga_per_jam' => $request->harga_per_jam,
            'status' => $request->status
        ]);

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit berhasil ditambahkan');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:100',
            'tipe_ps' => 'required|string|max:50',
            'harga_per_jam' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipakai'
        ]);

        $unit->update([
            'nama_unit' => $request->nama_unit,
            'tipe_ps' => $request->tipe_ps,
            'harga_per_jam' => $request->harga_per_jam,
            'status' => $request->status
        ]);

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit berhasil diupdate');
    }

    public function destroy($id)
    {
        $unit = Unit::findOrFail($id);

        // Cegah hapus jika unit sedang dipakai
        if ($unit->status === 'dipakai') {
            return redirect()
                ->route('units.index')
                ->with('error', 'Unit sedang dipakai, tidak bisa dihapus');
        }

        $unit->delete();

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit berhasil dihapus');
    }
}
