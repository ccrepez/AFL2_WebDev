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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body class="@yield('body_class')">
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    <script>
        const accountMenu = document.querySelector('.account-menu');

        if (accountMenu) {
            document.addEventListener('click', (event) => {
                if (!accountMenu.contains(event.target)) accountMenu.open = false;
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') accountMenu.open = false;
            });
        }

        document.querySelectorAll('.password-toggle').forEach((button) => {
            const input = button.previousElementSibling;
            button.addEventListener('click', () => {
                const isShown = input.type === 'text';
                input.type = isShown ? 'password' : 'text';
                button.setAttribute('aria-pressed', String(!isShown));
                button.setAttribute('aria-label', isShown ? 'Tampilkan password' : 'Sembunyikan password');
            });
        });

        (function () {
            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const groups = '.card-grid, .gallery, .features, .admin-cards, .menu-board, .photo-strip';
            const targets = document.querySelectorAll(
                'main > section:not(.showreel):not(.stack-card) .wrap > *:not(' + groups.split(', ').join('):not(') + '), ' +
                groups.split(', ').map((group) => 'main ' + group + ' > *').join(', ')
            );

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        entry.target.addEventListener('transitionend', () => {
                            entry.target.classList.remove('reveal', 'is-visible');
                            entry.target.style.removeProperty('--reveal-delay');
                        }, { once: true });
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px' });

            targets.forEach((element) => {
                const index = [...element.parentElement.children].indexOf(element);
                element.style.setProperty('--reveal-delay', Math.min(index, 5) * 0.08 + 's');
                element.classList.add('reveal');
                observer.observe(element);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
