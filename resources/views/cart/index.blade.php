@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Shopping List</h1>

    @if(!empty($cart) && count($cart) > 0)
        <div class="space-y-6">
            @foreach($cart as $id => $item)
                <div class="flex items-start space-x-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <div class="w-32 h-32 bg-gray-100 dark:bg-gray-700 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                        @if(isset($item['cover_image']))
                            <img src="{{ asset('storage/' . $item['cover_image']) }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="text-sm text-gray-400 dark:text-gray-500">No image</div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $item['title'] }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">by {{ $item['author'] }}</p>
                            </div>
                            <div class="text-lg font-bold text-gray-900 dark:text-white">
                                ${{ number_format($item['price'], 2) }}
                            </div>
                        </div>
                        <div class="mt-4 flex items-center space-x-4">
                            <div class="flex items-center space-x-2">
                                <label class="text-sm text-gray-600 dark:text-gray-400">Quantity:</label>
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="qty" onchange="this.form.submit()" class="block w-20 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        @for($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}" {{ $item['qty'] == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </form>
                            </div>
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-500">
                                    Remove
                                </button>
                            </form>
                        </div>
                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Subtotal: ${{ number_format($item['price'] * $item['qty'], 2) }}
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 mt-8">
                <div class="flex justify-between items-center text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    <span>Total</span>
                    <span>${{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['qty']), 2) }}</span>
                </div>
                <button type="button" class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-3 font-medium">
                    Proceed to Checkout
                </button>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-gray-600 dark:text-gray-400 mb-4">Your shopping list is empty</div>
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-blue-600 hover:text-blue-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Continue Shopping
            </a>
        </div>
    @endif
</div>
@endsection