<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Rental;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // total unit
        $totalUnits = Unit::count();

        // rental aktif = sekarang masih dalam durasi sewa
        $activeRentals = Rental::get()->filter(function ($rental) {
            $endTime = Carbon::parse($rental->created_at)
                        ->addHours($rental->lama_sewa);

            return now()->lessThan($endTime);
        })->count();

        // total pendapatan
        $totalIncome = Rental::sum('total_harga');

        return view('dashboard', compact(
            'totalUnits',
            'activeRentals',
            'totalIncome'
        ));
    }
}
