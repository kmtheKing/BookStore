<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function sellerShop(User $seller)
    {
        $books = Book::where('user_id', $seller->id)
                    ->where('is_active', true)
                    ->latest()
                    ->paginate(12);

        return view('shop.seller', [
            'seller' => $seller,
            'books' => $books
        ]);
    }
}