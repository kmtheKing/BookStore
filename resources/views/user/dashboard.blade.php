@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="lg:col-span-3 dark:bg-gray-900">
            <h1 class="text-3xl font-bold text-green-500 dark:text-green-400 mb-4">Customer Dashboard</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Welcome, {{ auth()->user()->name }}! View your order history here.</p>

            <h2 class="text-xl font-semibold mb-3 dark:text-white">Available books</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($books as $book)
                    <div class="border border-gray-700 rounded-lg p-4 bg-white dark:bg-gray-800 hover:shadow-lg transition">
                        <div class="h-36 bg-gray-100 mb-3 flex items-center justify-center overflow-hidden">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-gray-400 dark:text-gray-600">No image</div>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">by {{ $book->author }}</p>
                        <div class="mt-2 flex items-center justify-between">
                            <div class="font-bold dark:text-white">${{ number_format($book->price, 2) }}</div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('books.show', $book) }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">View</a>
                                <form action="{{ route('cart.add', $book) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-sm">Add</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        </div>

        <aside class="lg:col-span-1">
            <div class="sticky top-20">
                <div class="bg-gray-900 p-4">
                    <h2 class="text-xl text-white mb-4">Your Shopping List</h2>
                    @if(!empty($cart) && count($cart) > 0)
                        <div class="space-y-2">
                            @foreach($cart as $id => $item)
                                <div class="flex justify-between items-start text-gray-300">
                                    <div>
                                        <div>{{ $item['title'] }}</div>
                                        <div class="text-sm text-gray-500">{{ $item['qty'] }} × ${{ number_format($item['price'], 2) }}</div>
                                    </div>
                                    <div>${{ number_format($item['price'] * $item['qty'], 2) }}</div>
                                </div>
                            @endforeach

                            <div class="mt-4 pt-4 border-t border-gray-800">
                                <div class="flex justify-between items-center text-white">
                                    <div>Total</div>
                                    <div>${{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['qty']), 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('cart.index') }}" class="block mt-4 text-blue-400 hover:text-blue-300">View Cart</a>
                    @else
                        <p class="text-gray-400">Your shopping list is empty.</p>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection