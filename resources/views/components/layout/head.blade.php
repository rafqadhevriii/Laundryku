<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#083A64"><meta name="color-scheme" content="light">
<title>@yield('title','Laundryku') | Laundryku</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
/* Terapkan preferensi sidebar sebelum halaman digambar, agar tidak berkedip. */
(function () {
    try {
        if (localStorage.getItem('laundryku-sidebar') === 'collapsed') {
            document.documentElement.classList.add('is-sidebar-collapsed');
        }
    } catch (e) {}
})();
</script>
@vite(['resources/css/tokens.css','resources/css/base.css','resources/css/components.css','resources/css/shell.css','resources/css/pages.css','resources/css/motion.css','resources/css/auth.css','resources/css/print.css','resources/js/app.js'])
