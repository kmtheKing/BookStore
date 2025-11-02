@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-6">Latest Books</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($books as $book)
            <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden flex flex-col">
                <div class="h-56 bg-gray-100 overflow-hidden flex items-center justify-center">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-gray-400">No Image</div>
                    @endif
                </div>

                <div class="p-4 flex-1 flex flex-col">
                    <div>
                        <h2 class="font-semibold text-lg leading-tight">{{ $book->title }}</h2>
                        <p class="text-sm text-gray-600">by {{ $book->author }}</p>
                        <p class="mt-2 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($book->description, 110) }}</p>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="font-bold text-gray-900 text-lg">${{ number_format($book->price, 2) }}</span>

                        <div class="flex items-center space-x-2">
                            <a href="{{ route('books.show', $book) }}" class="px-3 py-1 bg-blue-600 text-white rounded">View</a>

                            <form action="{{ route('cart.add', $book) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>No books available.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $books->links() }}
    </div>
</div>
@endsection
