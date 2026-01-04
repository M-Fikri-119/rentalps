<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Unit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with('unit')->latest()->get();
        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $units = Unit::where('status', 'tersedia')->get();
        return view('rentals.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required',
            'unit_id'       => 'required',
            'lama_sewa'     => 'required|integer|min:1'
        ]);

        $unit = Unit::findOrFail($request->unit_id);

        $totalHarga = $unit->harga_per_jam * $request->lama_sewa;

        Rental::create([
            'nama_peminjam' => $request->nama_peminjam,
            'unit_id'       => $request->unit_id,
            'lama_sewa'     => $request->lama_sewa,
            'total_harga'   => $totalHarga,
            'waktu_mulai'   => Carbon::now('Asia/Jakarta') // FIX UTAMA
        ]);

        $unit->update(['status' => 'dipakai']);

        return redirect()->route('rentals.index');
    }

    public function edit(Rental $rental)
    {
        $units = Unit::all();
        return view('rentals.edit', compact('rental', 'units'));
    }

    public function update(Request $request, Rental $rental)
    {
        $unit = Unit::findOrFail($request->unit_id);
        $totalHarga = $unit->harga_per_jam * $request->lama_sewa;

        $rental->update([
            'nama_peminjam' => $request->nama_peminjam,
            'unit_id'       => $request->unit_id,
            'lama_sewa'     => $request->lama_sewa,
            'total_harga'   => $totalHarga,
        ]);

        return redirect()->route('rentals.index');
    }

    public function destroy(Rental $rental)
    {
        $rental->unit->update(['status' => 'tersedia']);
        $rental->delete();

        return back();
    }
}
