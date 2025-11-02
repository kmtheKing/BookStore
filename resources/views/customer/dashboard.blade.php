@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-blue-600 dark:text-blue-500 mb-2">Customer Dashboard</h1>
                    <p class="text-gray-600 dark:text-gray-400">Welcome back, {{ auth()->user()->name }}!</p>
                </div>

                @if(session('success'))
                    <div class="mb-8 p-4 bg-green-50 dark:bg-green-900/50 border border-green-200 dark:border-green-800 rounded-lg">
                        <div class="text-green-800 dark:text-green-200">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Available Books</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($books as $book)
                                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden hover:shadow-lg transition">
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-100 dark:bg-gray-700">
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-gray-500">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $book->title }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">by {{ $book->author }}</p>
                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="text-xl font-bold text-gray-900 dark:text-white">${{ number_format($book->price, 2) }}</div>
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('customer.books.show', $book) }}" 
                                                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                                    View Details
                                                </a>
                                                <form action="{{ route('customer.cart.add', $book) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                                        Add to Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $books->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shopping Cart Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-20">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Your Cart</h2>
                            @if(!empty($cart) && count($cart) > 0)
                                <div class="space-y-4">
                                    @foreach($cart as $id => $item)
                                        <div class="flex justify-between items-start pb-4 border-b border-gray-200 dark:border-gray-700">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900 dark:text-white">{{ $item['title'] }}</h4>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                                    Qty: {{ $item['quantity'] }} × ${{ number_format($item['price'], 2) }}
                                                </p>
                                            </div>
                                            <form action="{{ route('customer.cart.remove', $id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex justify-between text-lg font-semibold text-gray-900 dark:text-white">
                                        <span>Total:</span>
                                        <span>${{ number_format(array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart)), 2) }}</span>
                                    </div>
                                    <a href="#" class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                        Proceed to Checkout
                                    </a>
                                </div>
                            @else
                                <p class="text-gray-600 dark:text-gray-400">Your cart is empty.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection