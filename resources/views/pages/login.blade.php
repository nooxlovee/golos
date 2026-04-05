@extends('layouts.app')

@section('content')
    <main class="main auth-page">
        <div class="w">
            <div class="box auth-layout">
                <div class="auth-media">
                    <img src="{{asset('media/images/1.jpg')}}" alt="Школа">

                </div>
                <div class="panel auth-panel">
                    <h1 class="title auth-title">Авторизация</h1>
                    <form class="f" action="{{route('login')}}" method="post">
                        @csrf
                        <label class="lab">Email
                            <input type="email" name="email" class="inp" value="{{old('email')}}" placeholder="you@mail.ru">
                            @error('email') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Пароль
                            <input type="password" name="password" class="inp" placeholder="Ваш пароль">
                            @error('password') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <button type="submit" class="btn">Войти</button>
                        <p class="note">Нет аккаунта? <a href="{{route('view.register')}}">Регистрация</a></p>
                    </form>
                </div>
            </div>
        </div>
    </main>

@endsection
