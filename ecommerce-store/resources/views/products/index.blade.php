@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Products</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($products as $product)
            <div class="bg-white p-4 rounded-lg shadow">
                <a href="/products/{{ $product->id }}">
                    <h2 class="text-xl font-bold mb-2">{{ $product->name }}</h2>
                </a>
                <p class="text-gray-700 mb-2">{{ $product->description }}</p>
                <p class="text-lg font-bold text-gray-900 mb-2">${{ $product->price }}</p>
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded">
            </div>
        @endforeach
    </div>
@endsection
