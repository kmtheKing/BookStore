<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Use the injected request to get the authenticated user (IDE-friendly)
        $user = $request->user();

        // Get the authenticated user's books and paginate them
        $books = $user ? $user->books()->latest()->paginate(10) : collect();

        // Return a view and pass in the books
        return view('seller.books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $data['user_id'] = $request->user()->id;
        // Ensure description has a value (migration requires it)
        if (! isset($data['description']) || $data['description'] === null) {
            $data['description'] = '';
        }

        // Handle cover image upload (store on the public disk)
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        }

        \App\Models\Book::create($data);

        return redirect()->route('seller.books.index')->with('success', 'Book created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $book = \App\Models\Book::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
    $book->delete();
        return redirect()->route('seller.books.index')->with('success', 'Book deleted.');
    }
}
