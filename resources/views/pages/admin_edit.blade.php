@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <a href="{{route('admin.products')}}" class="btn2">← К товарам</a>
                    <h1 class="title">Редактирование товара</h1>
                    <form class="f" action="{{route('admin.product.update', $product->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <label class="lab">Текущее изображение
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Курс" class="mini">
                        </label>
                        <label class="lab">Название
                            <input type="text" name="title" class="inp" value="{{($product->title)}}">
                            @error('title') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Цена, ₽
                            <input type="number" name="price" class="inp" value="{{$product->price}}">
                            @error('price') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Категория
                            <select name="category_id" class="inp">
                                @foreach($categories as $category)
                                    <option value="{{$category->id}}" {{ $product->category_id === $category->id ? 'selected' : '' }}>
                                        {{$category->title}}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Описание
                            <textarea name="description" class="inp" rows="4">{{$product->description}}</textarea>
                            @error('description') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Новая фотография
                            <input type="file" name="image">
                            @error('image') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <button type="submit" class="btn">Сохранить изменения</button>
                    </form>
                </div>
        </div>
    </main>
@endsection
