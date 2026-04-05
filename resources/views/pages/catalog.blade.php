@extends('layouts.app')

@section('content')
    <main class="main catalog-page">
        <div class="w two">
            <aside class="box menu">
                <h2>Фильтр</h2>
                <a href="{{ route('view.catalog') }}" class="{{ $selectedCategoryId ? '' : 'on' }}">Все категории</a>
                @foreach($categories as $category)
                    <a href="{{ route('view.catalog', ['category' => $category->id]) }}" class="{{ $selectedCategoryId === $category->id ? 'on' : '' }}">
                        {{ $category->title }}
                    </a>
                @endforeach
            </aside>

            <section class="box panel">
                <h1 class="title" style="margin-top:0;">Каталог</h1>
                <p class="note" style="margin-bottom: 14px;">Найдено товаров: {{ $products->count() }}</p>

                @if($products->isEmpty())
                    <p class="note">По выбранному фильтру товаров не найдено.</p>
                @else
                    <div class="grid g3">
                        @foreach($products as $product)
                            <article class="card p1">
                                <img class="pic p1i" src="{{ asset('storage/' . $product->image) }}" alt="Курс">
                                <div class="p1c">
                                    <span class="cate">{{ $product->category->title ?? 'Категория' }}</span>
                                    <h3 class="p1t">{{ $product->title }}</h3>
                                    <p class="price p1p">{{ $product->price }} ₽</p>
                                    <div class="line">
                                        <a href="{{route('view.product', $product->id)}}" class="btn2">Подробнее</a>
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn">В корзину</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection
