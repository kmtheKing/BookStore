<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::where('is_active', true)->latest()->paginate(12);
        return view('customer.books.index', compact('books'));
    }

    public function show(Book $book)
    {
        return view('customer.books.show', compact('book'));
    }

    public function addToCart(Request $request, Book $book)
    {
        $cart = $request->session()->get('cart', []);
        
        if (isset($cart[$book->id])) {
            $cart[$book->id]['quantity']++;
        } else {
            $cart[$book->id] = [
                'title' => $book->title,
                'price' => $book->price,
                'quantity' => 1
            ];
        }

        $request->session()->put('cart', $cart);
        return back()->with('success', 'Book added to cart successfully!');
    }

    public function removeFromCart(Request $request, Book $book)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$book->id]);
        $request->session()->put('cart', $cart);
        return back()->with('success', 'Book removed from cart successfully!');
    }
}