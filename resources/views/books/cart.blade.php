@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-xl mb-4">Your Shopping List</h2>
    @if(empty($cart))
        <p>No items in your list.</p>
    @else
        <ul>
            @foreach($cart as $id => $item)
                <li class="mb-2">{{ $item['title'] }} — {{ $item['qty'] }} × ${{ number_format($item['price'],2) }}</li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
