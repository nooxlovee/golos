@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
            <aside class="box menu">
                <h2>Профиль</h2>
                <a class="on" href="{{route('view.profile')}}">Мои данные</a>
                <a href="{{route('view.orders')}}">Все заказы</a>
                <a href="{{route('view.cart')}}">Корзина</a>
                <form action="{{route('logout')}}" method="post">
                    @csrf
                    <button type="submit">Выход</button>
                </form>
            </aside>
            <div class="box panel">
                <h1 class="title" style="margin-top:0;">Данные пользователя</h1>
                <form action="{{route('profile.update', $user->id)}}" method="post" class="f">
                    @csrf
                    <label class="lab">Имя
                        <input type="text" name="name" class="inp" value="{{old('name', $user->name)}}">
                        @error('name') <span class="warn">{{$message}}</span> @enderror
                    </label>
                    <label class="lab">Email
                        <input type="text" name="email" class="inp" value="{{old('email', $user->email)}}" disabled>
                    </label>
                    <label class="lab">Телефон
                        <input type="text" name="phone" id="phone" class="inp" value="{{old('phone', $user->phone)}}">
                        @error('phone') <span class="warn">{{$message}}</span> @enderror
                    </label>
                    <button class="btn">Сохранить</button>
                </form>

                <h2 class="title">Последние заказы</h2>
                <div class="list">
                    @forelse($orders as $order)
                        <div class="box panel">
                            <div class="line">
                                <b>Заказ №{{$order->id}}</b>
                                <span class="status">{{$order->status}}</span>
                                <span class="note">{{$order->created_at->format('d.m.Y')}}</span>
                            </div>
                            <p class="note" style="margin-top:8px;">Итого: {{$order->total}} ₽</p>
                        </div>
                    @empty
                        <p class="note">Заказов пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('phone');
            if (!input) return;

            input.addEventListener('input', () => {
                let digits = input.value.replace(/\D/g, '');

                // если пользователь начал с 7 или 8 — приводим к российскому формату
                if (digits.startsWith('8')) digits = '7' + digits.slice(1);
                if (!digits.startsWith('7')) digits = '7' + digits;

                // оставляем только 11 цифр: 7 + 10 цифр номера
                digits = digits.slice(0, 11);

                const p = digits.slice(1); // после первой 7
                let formatted = '+7';

                if (p.length > 0) formatted += '(' + p.slice(0, 3);
                if (p.length >= 3) formatted += ')';
                if (p.length > 3) formatted += '-' + p.slice(3, 6);
                if (p.length > 6) formatted += '-' + p.slice(6, 8);
                if (p.length > 8) formatted += '-' + p.slice(8, 10);

                input.value = formatted;
            });
        });
    </script>
@endsection
