<!DOCTYPE html>

<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>
    <link rel="stylesheet" href="{{ asset('/app.css') }}">
</head>

<body>
    <div id="wrapper">
        <div id="page">
            <div id="sidebar">
                <div class="side-box">
                    <h3>Основное меню</h3>
                    <ul class="list">
                        <li class="first "><a href="{{ route('main') }}">Главная</a></li>
                        <li><a href="{{ route('post') }}">Посты</a></li>
                        <nav class="navigation">
                            <li class="dropdown">
                                <a href="{{ route('main') }}" class="dropdown-toggle">Категории</a>
                                <ul class="dropdown-content">
                                    <li><a href="{{ route('category.get_products', '1') }}">Электроника</a>
                                    </li>
                                    <li><a href="{{ route('category.get_products', "3") }}">Мужская
                                            одежда</a></li>
                                    <li><a href="{{ route('category.get_products', "4") }}">Женская
                                            одежда</a></li>
                                    <li><a href="{{ route('category.get_products', '2') }}">Бижутерия</a>
                                    </li>
                                </ul>
                            </li>
                        </nav>
                    </ul>

                </div>
            </div>
            <div id="content">
                <div class="box">
                    @yield('content')
                </div>
                <br class="clearfix" />
            </div>
            <br class="clearfix" />
        </div>
        <div id="page-bottom">
            <br class="clearfix" />
        </div>
    </div>
</body>

</html>
