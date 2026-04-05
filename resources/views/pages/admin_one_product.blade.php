@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w">
            <a href="{{route('admin.products')}}" class="btn2">← Назад</a>
            <article class="hero" style="margin-top:12px;">
                <div class="box">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Курс" class="heroimg">
                </div>
                <div class="box herotxt">
                    <span class="tag">{{$product->category->title}}</span>
                    <h1 class="t1">{{$product->title}}</h1>
                    <p class="price">{{$product->price}} ₽</p>
                    <p class="sub">{{$product->description}}</p>
                    <div class="line">
                        <a href="{{route('admin.product.edit', $product->id)}}" class="btn2">Редактировать</a>
                        <a href="{{route('admin.product.delete', $product->id)}}" class="btn3">Удалить</a>
                    </div>
                </div>
            </article>
        </div>
    </main>
@endsection
