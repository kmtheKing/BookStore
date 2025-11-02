<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::latest()->paginate(9);
        $cart = $request->session()->get('cart', []);
        return view('customer.dashboard', compact('books', 'cart'));
    }
}