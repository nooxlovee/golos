@extends('layouts.app')

@section('content')
    <main class="main auth-page">
        <div class="w">
            <div class="box auth-layout">
                <div class="auth-media">
                    <img src="{{asset('media/images/1.jpg')}}" alt="Школа">
                </div>
                <div class="panel auth-panel">
                    <h1 class="title auth-title">Регистрация</h1>
                    <form class="f" action="{{route('register')}}" method="post">
                        @csrf
                        <label class="lab">Имя
                            <input type="text" name="name" class="inp" value="{{old('name')}}" placeholder="Ваше имя">
                            @error('name') <span class="warn">{{$message}}</span> @enderror
                        </label>

                        <label class="lab">Email
                            <input type="email" name="email" class="inp" value="{{old('email')}}" placeholder="you@mail.ru">
                            @error('email') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Пароль
                            <input type="password" name="password" class="inp" placeholder="Не менее 6 символов">
                            @error('password') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <label class="lab">Подтверждение
                            <input type="password" name="password_confirmation" class="inp" placeholder="Повторите пароль">
                            @error('password_confirmation') <span class="warn">{{$message}}</span> @enderror
                        </label>
                        <button type="submit" class="btn">Создать аккаунт</button>
                        <p class="note">Уже есть аккаунт? <a href="{{route('view.login')}}">Войти</a></p>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
