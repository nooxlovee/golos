@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <div class="line">
                        <h1 class="title" style="margin:0 auto 0 0;">Категории</h1>
                        <a href="{{route('admin.category.create')}}" class="btn">Добавить категорию</a>
                    </div>
                    <p class="note" style="margin:8px 0 14px;">Создание, редактирование и удаление категорий.</p>

                    <table class="tb">
                        <thead>
                        <tr>
                            <th>Название категории</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{$category->title}}</td>
                                <td>
                                    <div class="line">
                                        <a href="{{route('admin.category.edit', $category->id)}}" class="btn2">Редактировать</a>
                                        <a href="{{route('admin.category.delete', $category->id)}}" class="btn3">Удалить</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <p>Категорий нет</p>
                        @endforelse
                        </tbody>
                    </table>
                </div>
        </div>
    </main>
@endsection
