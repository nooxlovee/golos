@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <a href="{{route('admin.categories')}}" class="btn2">← К категориям</a>
                    <h1 class="title">Редактирование категории</h1>

                    <form class="f" action="{{route('admin.category.update', $category->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <label class="lab">Название категории
                            <input type="text" name="title" class="inp" value="{{old('title', $category->title)}}">
                            @error('title') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <button type="submit" class="btn">Сохранить изменения</button>
                    </form>
                </div>
        </div>
    </main>

@endsection
