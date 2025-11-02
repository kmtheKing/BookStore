@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">Books</h2>
        <a href="{{ route('admin.books.create') }}" class="px-3 py-2 bg-green-600 text-white rounded">New Book</a>
    </div>

    @if(session('success'))
        <div class="mb-4 text-green-700">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="text-left p-2">Title</th>
                <th class="text-left p-2">Author</th>
                <th class="text-left p-2">Category</th>
                <th class="text-left p-2">Price</th>
                <th class="text-left p-2">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr class="border-t">
                    <td class="p-2">{{ $book->title }}</td>
                    <td class="p-2">{{ $book->author }}</td>
                    <td class="p-2">{{ $book->category->name ?? '-' }}</td>
                    <td class="p-2">{{ number_format($book->price, 2) }}</td>
                    <td class="p-2">{{ $book->stock_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $books->links() }}
    </div>
</div>
@endsection
