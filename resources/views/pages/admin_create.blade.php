@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <a href="{{route('admin.products')}}" class="btn2">← К товарам</a>
                    <h1 class="title">Создание товара</h1>
                    <form class="f" action="{{route('admin.product.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <label class="lab">Название
                            <input type="text" name="title" class="inp" placeholder="Название курса">
                            @error('title') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Цена, ₽
                            <input type="number" name="price" class="inp" placeholder="10000">
                            @error('price') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Категория
                            <select name="category_id" class="inp">
                                @foreach($categories as $category)
                                    <option value="{{$category->id}}">{{$category->title}}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Описание
                            <textarea name="description" class="inp" rows="4" placeholder="О чем курс"></textarea>
                            @error('description') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Фотография
                            <input type="file" name="image">
                            @error('image') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <button type="submit" class="btn">Создать товар</button>
                    </form>
                </div>
        </div>
    </main>
@endsection
