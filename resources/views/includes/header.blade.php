<header class="top">
    <div class="w topin">
        <a href="{{route('view.main')}}" class="brand"><img class="logo" src="{{ asset('media/images/logo.png') }}" alt="Логотип"></a>
        <button class="burger" type="button" aria-label="Открыть меню">
            <span></span><span></span><span></span>
        </button>
        <nav class="nav">
            <a href="{{route('view.main')}}">Главная</a>
            <a href="{{route('view.catalog')}}">Каталог</a>
            <a href="{{route('view.main')}}#about">О школе</a>
            <a href="{{route('view.main')}}#faq">Вопрос-ответ</a>
            <a href="{{route('view.main')}}#contacts">Контакты</a>
        </nav>
        <div class="act">
            @auth()
                @if(auth()->user()->role === 'admin')
                    <a href="{{route('admin.products')}}">Админка</a>
                @else
                    <a href="{{route('view.cart')}}">Корзина</a>
                    <a href="{{route('view.profile')}}">Профиль</a>
                @endif
            @endauth
            @guest
                <a href="{{route('view.login')}}">Вход</a>
                <a href="{{route('view.register')}}">Регистрация</a>
            @endguest
        </div>
    </div>
</header>
