@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <h1 class="title" style="margin-top:0;">Заказы покупателей</h1>
                    <p class="note" style="margin-bottom: 12px;">Управление заказами и статусами.</p>
                    <div class="list">
                        @forelse($orders as $order)
                            <div class="box panel">
                                <div class="line">
                                    <b>Заказ № {{ $order->id }}</b>
                                    <span class="note">от {{ $order->created_at->format('d.m.Y H:i') }}</span>
                                    <span class="status">{{ $order->status }}</span>
                                </div>
                                <p class="note" style="margin-top:6px;">{{ $order->user->name }} ({{ $order->user->email }})</p>
                                @if($order->user->phone)
                                    <p class="note">Телефон: {{ $order->user->phone }}</p>
                                @endif
                                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="line" style="margin:8px 0;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="inp" onchange="this.form.submit()" style="max-width: 240px;">
                                        <option value="В обработке" {{ $order->status === 'В обработке' ? 'selected' : '' }}>В обработке</option>
                                        <option value="Выполнен" {{ $order->status === 'Выполнен' ? 'selected' : '' }}>Выполнен</option>
                                        <option value="Отменен" {{ $order->status === 'Отменен' ? 'selected' : '' }}>Отменен</option>
                                    </select>
                                    @error('status') <span class="warn">{{$message}}</span> @enderror
                                    <noscript><button type="submit" class="btn2">Изменить</button></noscript>
                                </form>
                                <div>
                                    <h4 style="margin-bottom: 8px;">Товары:</h4>
                                    <ul style="list-style: none;">
                                        @foreach($order->items as $item)
                                            <li style="display: flex; justify-content: space-between; gap: 8px; padding: 5px 0;">
                                                <span>{{ $item->product->title ?? 'Товар удален' }} ({{ $item->count }} шт.)</span>
                                                <strong>{{ $item->subtotal }} ₽</strong>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <p style="margin-top:8px;"><b>Итого: {{ $order->total }} ₽</b></p>
                                </div>
                            </div>
                        @empty
                            <p>Заказов пока нет.</p>
                        @endforelse
                    </div>

                </div>
        </div>
    </main>
@endsection
