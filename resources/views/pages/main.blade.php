@extends('layouts.app')

@section('content')
    <main class="main home">
        <div class="w">
            <section class="s1 box" style="background-image: url('{{ asset('media/images/banner.png') }}');">
                <div class="s1o">
                    <h1 class="t1">Голос. Сцена. Харизма.</h1>
                    <p class="sub">Современная школа для тех, кто хочет выступать уверенно и звучать убедительно.</p>
                    <div class="s1n">
                        <span>Собственная сцена</span>
                        <span>50+ выступлений в год</span>
                        <span>Пробное занятие бесплатно</span>
                    </div>
                </div>
            </section>

            <section class="s2 box" id="about">
                <div class="s2l">
                    <img src="{{asset('media/images/about.png')}}" alt="О школе">
                </div>
                <div class="s2r">
                    <h2 class="title">О нас</h2>
                    <p>Даем не только технику речи, но и уверенную сценическую подачу. На занятиях много практики, этюдов, импровизации и живой обратной связи от преподавателей.</p>
                    <div class="s2k">
                        <div><b>01</b><span>Постановка голоса и дикции</span></div>
                        <div><b>02</b><span>Публичные выступления без страха</span></div>
                        <div><b>03</b><span>Актерская свобода и пластика</span></div>
                    </div>
                </div>
            </section>

            <section class="s3 box">
                <div class="news-head s3h">
                    <div class="line">
                        <button class="sm prev" type="button">←</button>
                        <button class="sm next" type="button">→</button>
                    </div>
                </div>
                <div class="slider">
                    <div class="slides">
                        <article class="slide s3slide">
                            <div class="s3t">
                                <p>Мы находим индивидуальный подход к каждому ученику. Даже в группе каждый получает внимание и понятный путь развития.</p>
                                <span>Индивидуальный подход</span>
                            </div>
                            <div class="s3i">
                                <img src="{{asset('media/images/1.jpg')}}" alt="Студия">
                            </div>
                        </article>
                        <article class="slide s3slide">
                            <div class="s3t">
                                <p>Каждое занятие построено на практике: работа с голосом, телом и речью, чтобы результат был заметен уже через несколько недель.</p>
                                <span>Практика и поддержка</span>
                            </div>
                            <div class="s3i">
                                <img src="{{asset('media/images/2.png')}}" alt="Занятие">
                            </div>
                        </article>
                        <article class="slide s3slide">
                            <div class="s3t">
                                <p>Мы формируем безопасную и мотивирующую среду, где можно раскрыться, избавиться от зажимов и выступать уверенно.</p>
                                <span>Уверенность на сцене</span>
                            </div>
                            <div class="s3i">
                                <img src="{{asset('media/images/3.png')}}" alt="Выступление">
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="m3" id="catalog">
                <div class="m3top">
                    <h2 class="title">Каталог</h2>
                    <a href="{{route('view.catalog')}}" class="btn">В каталог</a>
                </div>
                <div class="grid g3">
                @forelse($products->take(3) as $product)
                    <article class="card p1">
                        <img class="pic p1i" src="{{ asset('storage/' . $product->image) }}" alt="Курс">
                        <div class="p1c">
                            <span class="cate">{{$product->category->title ?? 'Категория'}}</span>
                            <h3 class="p1t">{{$product->title}}</h3>
                            <p class="price p1p">{{$product->price}} ₽</p>
                            <div class="line">
                                <a href="{{route('view.product', $product->id)}}" class="btn2">Подробнее</a>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">@csrf <button type="submit" class="btn">В корзину</button></form>
                            </div>
                        </div>
                    </article>
                @empty
                    <p>Пока нет товаров.</p>
                @endforelse
                </div>
            </section>

            <section class="faq m5" id="faq">
                <h2 class="title">Вопрос-ответ</h2>
                <div class="acc">
                    <div class="acc-item">
                        <button class="acc-btn" type="button">Подходит ли обучение для новичков?</button>
                        <div class="acc-body"><p>Да. Есть стартовые группы, где все шаги объясняются с нуля.</p></div>
                    </div>
                    <div class="acc-item">
                        <button class="acc-btn" type="button">Сколько длится один курс?</button>
                        <div class="acc-body"><p>Обычно 1.5-2 месяца, в зависимости от программы и формата.</p></div>
                    </div>
                    <div class="acc-item">
                        <button class="acc-btn" type="button">Можно ли заниматься индивидуально?</button>
                        <div class="acc-body"><p>Да, доступны индивидуальные занятия по речи и сценической подаче.</p></div>
                    </div>
                </div>
            </section>

            <section class="contacts box m6" id="contacts">
                <div class="ct-info">
                    <h2 class="title ct-title">Контакты</h2>

                    <div class="ct-list">
                        <div class="ct-item">
                            <span>Телефон</span>
                            <a href="tel:+79990000000">+7 (999) 000-00-00</a>
                        </div>
                        <div class="ct-item">
                            <span>Почта</span>
                            <a href="mailto:hello@school.local">school@mail.ru</a>
                        </div>
                        <div class="ct-item">
                            <span>Адрес</span>
                            <p>г. Казань, Галиева, 21</p>
                        </div>
                    </div>
                </div>
                <img class="ct-img" src="{{asset('media/images/map.png')}}" alt="Карта">
            </section>
        </div>

        <div class="modal hidden" id="info-modal">
            <div class="modal-inner">
                <button class="modal-close" type="button" aria-label="Закрыть">×</button>
                <img src="{{asset('media/images/modalka.png')}}" alt="Пробный урок">
            </div>
        </div>
    </main>
@endsection
