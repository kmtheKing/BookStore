<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function addToCart(Request $request, Book $book)
    {
        $cart = $request->session()->get('cart', []);
        $cart[$book->id] = ['title' => $book->title, 'price' => $book->price, 'qty' => ($cart[$book->id]['qty'] ?? 0) + 1];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function cart(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return view('books.cart', compact('cart'));
    }
}
