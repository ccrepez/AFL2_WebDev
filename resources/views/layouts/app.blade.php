<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Divija | Homemade for you')</title>
    <meta name="description" content="Divija menghadirkan susu kedelai, sari kacang hijau almond, dan jelly milk yang diolah sendiri dari bahan pilihan. Tanpa pengawet, menggunakan gula asli, dan dikemas higienis dalam botol.">
    <meta name="theme-color" content="#FFF8EC">
    <link rel="icon" href="{{ asset('images/brand/logo-divija.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&family=Caveat:wght@600;700&family=Lilita+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=ac_unit,add,arrow_forward,chat,chevron_left,chevron_right,eco,favorite,grain,home,logout,search,spa,verified_user,visibility,visibility_off,water_bottle&display=block" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body class="@yield('body_class')">
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    @stack('scripts')
</body>
</html>
