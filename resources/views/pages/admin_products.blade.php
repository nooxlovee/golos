@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <div class="line">
                        <h1 class="title" style="margin:0 auto 0 0;">Товары</h1>
                        <a href="{{route('admin.product.create')}}" class="btn">Добавить товар</a>
                    </div>
                    <p class="note" style="margin:8px 0 14px;">Список курсов и программ школы.</p>

                    <div class="grid">
                        @forelse($products as $product)
                        <article class="card">
                            <img class="pic" src="{{ asset('storage/' . $product->image) }}" alt="Курс">
                            <div class="cnt">
                                <h3>{{$product->title}}</h3>
                                <p class="price">{{$product->price}} ₽</p>
                                <p>Категория: {{$product->category->title}}</p>
                                <div class="line">
                                    <a href="{{route('admin.product', $product->id)}}" class="btn2">Подробнее</a>
                                </div>
                            </div>
                        </article>
                        @empty
                            <h5>Товаров нет</h5>
                        @endforelse
                    </div>
                </div>
        </div>
    </main>
@endsection
