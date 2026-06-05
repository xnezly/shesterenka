<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column vh-100">
    <header
        class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom container" >
        <div class="col-md-3 mb-2 mb-md-0"><a href="/" class="d-inline-flex link-body-emphasis text-decoration-none">
                <img src="../img/banner.jpg" class="logo">
            </a></div>
        <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
            <li><a href="{{ route('home') }}" class="nav-link px-2 link-secondary">Главная</a></li>
            <li><a href="{{ route('cabinet') }}" class="nav-link px-2">Личный кабинет</a></li>
        </ul>
        @guest()
        <div class="col-md-3 text-end">
            <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Вход</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Регистрация</a>
        </div>
        @endguest
        @auth()
        <div class="col-md-3 text-end">
            <a href="{{ route('logout') }}" class="btn btn-outline-primary me-2">Выход</a>
        </div>
        @endauth
    </header>

    <main class="container flex-grow-1">
        @yield('content')
    </main>

    <div class="container">
        <footer class="py-3 my-4">
            <ul class="nav justify-content-center border-bottom pb-3 mb-3">
                <li><a href="{{ route('home') }}" class="nav-link px-2 link-secondary">Главная</a></li>
                <li><a href="{{ route('cabinet') }}" class="nav-link px-2">Личный кабинет</a></li>
            </ul>
            <p class="text-center text-body-secondary">© 2025 Company, Inc</p></footer>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>
