@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <h1 class="mb-4">قائمة الطعام</h1>
    <div class="mb-3">
    <a href="{{ route('products.index') }}" class="btn btn-outline-dark">الكل</a>
    <a href="{{ route('products.category', 'meals') }}" class="btn btn-outline-dark">وجبات</a>
    <a href="{{ route('products.category', 'pizza') }}" class="btn btn-outline-dark">بيتزا</a>
    <a href="{{ route('products.category', 'salads') }}" class="btn btn-outline-dark">سلطات</a>
</div>

@isset($category)
    <p>تصنيف {{ $category }}، عدد الوجبات: {{ count($products) }}</p>
@endisset

    <div class="row g-3">
        @forelse ($products as $product)
            <div class="col-md-4">
                <div @class(['card', 'h-100', 'border-primary' => $loop->first])>
                    <div class="card-body">
                        <h5 class="card-title">{{ $loop->iteration }}. {{ $product['name'] }}</h5>

                        @if ($loop->first)
                            <span class="badge bg-primary">الأكثر طلباً</span>
                        @endif

                        @if ($product['price'] < 50)
                            <span class="badge bg-danger">عرض خاص</span>
                        @endif

                        <p class="card-text mt-2">{{ $product['price'] }} شيكل</p>

                        <a href="{{ route('products.show', $product['id']) }}" class="btn btn-dark">التفاصيل</a>
                    </div>
                </div>
            </div>
        @empty
            <p>لا يوجد عناصر حالياً</p>
        @endforelse
    </div>
@endsection