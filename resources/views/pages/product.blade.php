@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w">
            <a href="{{route('view.catalog')}}" class="btn2">← Назад</a>
            <article class="hero" style="margin-top:12px;">
                <div class="box">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Курс" class="heroimg">
                </div>
                <div class="box herotxt">
                    <span class="tag">{{$product->category->title}}</span>
                    <h1 class="t1">{{$product->title}}</h1>
                    <p class="price">{{$product->price}} ₽</p>
                    <p class="sub">{{$product->description}}</p>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn">Добавить в корзину</button>
                    </form>
                </div>
            </article>
        </div>
    </main>
@endsection
