<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
protected $fillable = [
        'nama_peminjam',
        'unit_id',
        'lama_sewa',
        'total_harga',
        'waktu_mulai'
    ];

    public function index()
{
    $rentals = Rental::with('unit')->get();
    return view('rentals.index', compact('rentals'));
}

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
