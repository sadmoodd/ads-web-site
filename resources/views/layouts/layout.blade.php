<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Объявления - Главная')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Шапка с навигацией -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('ads.index') }}">
                <i class="fas fa-bullhorn me-2"></i>Объявления
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ads.index') }}">Главная</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Категории
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Авто</a></li>
                            <li><a class="dropdown-item" href="#">Недвижимость</a></li>
                            <li><a class="dropdown-item" href="#">Электроника</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">Все категории</a></li>
                        </ul>
                    </li>
                </ul>
                
                <form class="d-flex me-3" role="search">
                    <div class="input-group">
                        <input class="form-control" type="search" placeholder="Поиск объявлений" aria-label="Search">
                        <button class="btn btn-warning" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                
                <div class="navbar-nav">
                    @auth
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Профиль</a></li>
                                <li><a class="dropdown-item" href="#"></a>Мои объявления</a></li>
                                @if (Auth::user()->isAdmin())   
                                    <li><a class="dropdown-item" href="#">Админка</a></li>
                                @endif

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">Выйти</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        <a class="nav-link btn btn-outline-light ms-2" href="#">
                            <i class="fas fa-plus me-1"></i>Добавить
                        </a>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Войти</a>
                        <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                    @endauth
                    
                </div>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="container my-4">
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Объявления</h5>
                    <p>Платформа для покупки и продажи товаров и услуг.</p>
                </div>
                <div class="col-md-4">
                    <h6>Категории</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Авто</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Недвижимость</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Работа</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Контакты</h6>
                    <p><i class="fas fa-envelope me-2"></i>support@obavleniya.ru</p>
                    <p><i class="fas fa-phone me-2"></i>+7 (999) 123-45-67</p>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <p>&copy; 2025 Объявления. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @yield('scripts')
</body>
</html>
