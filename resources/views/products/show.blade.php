@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">{{ $product['name'] }}</h1>
            <p>رقم الوجبة: {{ $product['id'] }}</p>
            <p>السعر: {{ $product['price'] }} شيكل</p>
            <p>التصنيف: {{ $product['category'] }}</p>
            <p>الوصف: {{ $product['description'] }}</p>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
        </div>
    </div>
@endsection