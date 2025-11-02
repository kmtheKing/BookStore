@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Your Books</h2>
        <a href="{{ route('seller.books.create') }}" class="px-3 py-2 bg-green-600 text-white rounded">Add Book</a>
    </div>

    @if(session('success'))<div class="mb-4 text-green-700">{{ session('success') }}</div>@endif

    <table class="w-full">
        <thead><tr><th>Title</th><th>Price</th><th>Stock</th><th></th></tr></thead>
        <tbody>
            @foreach($books as $book)
                <tr class="border-t">
                    <td class="p-2">{{ $book->title }}</td>
                    <td class="p-2">${{ number_format($book->price,2) }}</td>
                    <td class="p-2">{{ $book->stock_quantity }}</td>
                    <td class="p-2">
                        <form method="POST" action="{{ route('seller.books.destroy', $book) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">{{ $books->links() }}</div>
</div>
@endsection
