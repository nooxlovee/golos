@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
            <aside class="box menu">
                <h2>Профиль</h2>
                <a href="{{route('view.profile')}}">Мои данные</a>
                <a class="on" href="{{route('view.orders')}}">История заказов</a>
                <a href="{{route('view.cart')}}">Корзина</a>
            </aside>
            <div class="box panel">
                <h1 class="title" style="margin-top:0;">История заказов</h1>
                <div class="line" style="margin-bottom:10px;">
                    <button type="button" class="sm fl on" data-status="all">Все</button>
                    <button type="button" class="sm fl" data-status="В обработке">В обработке</button>
                    <button type="button" class="sm fl" data-status="Выполнен">Выполнен</button>
                    <button type="button" class="sm fl" data-status="Отменен">Отменен</button>
                </div>
                <div class="list">
                    @forelse($orders as $order)
                        <div class="box panel ord" data-status="{{ $order->status }}">
                            <div class="line">
                                <b>Заказ №{{ $order->id }}</b>
                                <span class="status">{{ $order->status }}</span>
                                <span class="note">{{ $order->created_at->format('d.m.Y') }}</span>
                            </div>
                            <div style="margin-top:8px;">
                                @foreach($order->items as $item)
                                    <p class="note">{{ $item->product->title ?? 'Товар удален' }} — {{ $item->count }} шт. / {{ $item->subtotal }} ₽</p>
                                @endforeach
                            </div>
                            <p style="margin-top:8px;"><b>Итого: {{ $order->total }} ₽</b></p>
                        </div>
                    @empty
                        <p>У вас пока нет заказов.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterBtns = document.querySelectorAll('.fl');
            const orderCards = document.querySelectorAll('.ord');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(b => b.classList.remove('on'));
                    this.classList.add('on');

                    const status = this.getAttribute('data-status');

                    orderCards.forEach(card => {
                        if (status === 'all' || card.getAttribute('data-status') === status) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        })
    </script>
@endsection
