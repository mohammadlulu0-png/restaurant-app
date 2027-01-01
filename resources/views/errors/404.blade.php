@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-1">404</h1>
        <p class="fs-4">الصفحة غير موجودة</p>
        <a href="{{ route('home') }}" class="btn btn-dark">العودة للرئيسية</a>
    </div>
@endsection