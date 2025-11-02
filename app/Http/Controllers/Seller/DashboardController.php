<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::where('user_id', Auth::id())->count();
        $activeListings = Book::where('user_id', Auth::id())->where('is_active', true)->count();
        $totalSales = 0; // Will be implemented when we add the orders system
        $recentBooks = Book::where('user_id', Auth::id())
                          ->latest()
                          ->take(5)
                          ->get();

        return view('seller.dashboard', compact('totalBooks', 'activeListings', 'totalSales', 'recentBooks'));
    }
}