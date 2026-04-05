@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <a href="{{route('admin.products')}}" class="btn2">← К товарам</a>
                    <h1 class="title">Удаление товара</h1>

                    <p class="warn" style="margin-bottom: 16px;">Вы действительно хотите удалить этот товар? Это действие нельзя отменить.</p>

                    <div class="card" style="max-width: 420px; margin-bottom: 24px;">
                        <img class="pic" src="{{ asset('storage/' . $product->image) }}" alt="Курс">
                        <div class="cnt">
                            <h3>{{$product->title}}</h3>
                            <p class="price">{{$product->price}} ₽</p>
                            <p>Категория: {{$product->category->title}}</p>
                        </div>
                    </div>

                    <form action="{{route('admin.product.destroy', $product->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <div class="line">
                            <button type="submit" class="btn3">Удалить товар</button>
                            <a href="{{route('admin.product', $product->id)}}" class="btn2">Отмена</a>
                        </div>
                    </form>
                </div>
        </div>
    </main>
@endsection
