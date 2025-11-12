@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="bg-white p-4 rounded-lg shadow">
        <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
        <p class="text-gray-700 mb-4">{{ $product->description }}</p>
        <p class="text-2xl font-bold text-gray-900 mb-4">${{ $product->price }}</p>
        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded">
    </div>
@endsection
