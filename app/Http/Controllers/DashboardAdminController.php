<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrowing;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $totalBuku      = Book::count();
        $totalPeminjam  = Borrowing::distinct('name')->count('name');
        $sedangDipinjam = Borrowing::where('status', 'dipinjam')->count();

            // Data chart 6 bulan terakhir
            $chartData = Borrowing::selectRaw('MONTH(borrow_date) as bulan, COUNT(*) as total')
            ->whereYear('borrow_date', now()->year)
            ->whereRaw('borrow_date >= ?', [now()->subMonths(5)->startOfMonth()])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();


        return view('dashboard', compact(
            'totalBuku',
            'totalPeminjam',
            'sedangDipinjam',
            'chartData'
        ));
    }
}
