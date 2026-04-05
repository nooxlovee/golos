@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w">
            <a href="{{route('view.catalog')}}" class="btn2">← Назад в каталог</a>
            <h1 class="title">Корзина</h1>

            @if($cartItems->isEmpty())
                <div class="box panel">
                    <p class="note">В корзине пока ничего нет.</p>
                    <a href="{{route('view.catalog')}}" class="btn" style="margin-top:10px;">Перейти в каталог</a>
                </div>
            @else
                <div class="list">
                    @foreach($cartItems as $item)
                        @php
                            $product = $item->product;
                            $price = $product->price ?? 0;
                            $subtotal = $item->count * $price;
                        @endphp
                        <div class="box carti">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Курс" class="mini">
                            <div>
                                <h3>{{ $product->title ?? 'Товар недоступен' }}</h3>
                                <p class="note">{{ $price }} ₽</p>
                            </div>
                            <div class="qty">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="sm" aria-label="Уменьшить">−</button>
                                </form>
                                <span>{{ $item->count }}</span>
                                <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="sm" aria-label="Увеличить">+</button>
                                </form>
                            </div>
                            <p><b>{{ $subtotal }} ₽</b></p>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn3" aria-label="Удалить">Удалить</button>
                            </form>
                        </div>
                    @endforeach
                </div>
                <div class="box panel" style="margin-top:12px;">
                    <p class="price">Итого: {{ $total }} ₽</p>
                    <form action="{{ route('order.create') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn">Оформить заказ</button>
                    </form>
                </div>
            @endif
        </div>
    </main>
@endsection
