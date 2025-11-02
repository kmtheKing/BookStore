<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        $books = Book::with('category', 'seller')->latest()->paginate(12);

        return view('home.index', compact('books'));
    }
}
