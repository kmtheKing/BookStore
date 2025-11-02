@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-semibold">{{ $book->title }}</h1>
    <p class="text-sm text-gray-600">by {{ $book->author }}</p>
    <p class="mt-4">{{ $book->description }}</p>
    <div class="mt-4 flex items-center justify-between">
        <div class="font-bold">${{ number_format($book->price,2) }}</div>
        <form method="POST" action="{{ route('cart.add', $book) }}">
            @csrf
            <button class="px-3 py-2 bg-green-600 text-white rounded">Add to list</button>
        </form>
    </div>
</div>
@endsection
