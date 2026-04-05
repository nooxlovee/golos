@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <a href="{{route('admin.categories')}}" class="btn2">← К категориям</a>
                    <h1 class="title">Удаление категории</h1>

                    <p class="warn" style="margin-bottom: 16px;">Вы действительно хотите удалить категорию? Это действие нельзя отменить.</p>

                    <div class="box panel" style="margin-bottom: 10px;">
                        <span class="status">Категория: {{$category->title}}</span>
                    </div>
                    <form action="{{route('admin.category.destroy', $category->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <div class="line">
                            <button type="submit" class="btn3">Удалить категорию</button>
                            <a href="{{route('admin.categories')}}" class="btn2">Отмена</a>
                        </div>
                    </form>
                </div>
        </div>
    </main>
@endsection
