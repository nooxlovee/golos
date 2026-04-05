@extends('layouts.app')

@section('content')
    <main class="main">
        <div class="w two">
                @include('includes.admin')
                <div class="box panel">
                    <a href="{{route('admin.categories')}}" class="btn2">← К категориям</a>
                    <h1 class="title">Создание категории</h1>

                    <form class="f" action="{{route('admin.category.store')}}" method="post">
                        @csrf
                        <label class="lab">Название категории
                            <input type="text" name="title" class="inp" placeholder="Например: Интенсивы">
                            @error('title') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <button type="submit" class="btn">Создать категорию</button>
                    </form>
                </div>
        </div>
    </main>
@endsection
