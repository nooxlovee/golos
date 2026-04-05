<aside class="box menu">
    <h2>Админ-панель</h2>
    <a href="{{route('admin.products')}}" class="{{ request()->routeIs('admin.products*') || request()->routeIs('admin.product*') ? 'on' : '' }}">Товары</a>
    <a href="{{route('admin.categories')}}" class="{{ request()->routeIs('admin.category*') || request()->routeIs('admin.categories*') ? 'on' : '' }}">Категории</a>
    <a href="{{route('admin.orders')}}" class="{{ request()->routeIs('admin.orders*') ? 'on' : '' }}">Заказы</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Выход</button>
    </form>
</aside>
