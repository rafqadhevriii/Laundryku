@php
    // Tailwind CDN menjadi satu-satunya sumber styling browser.
@endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#2563EB">
<meta name="color-scheme" content="light">
<title>@yield('title', 'Laundryku') | Laundryku</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

<script>
    tailwind.config = {
        corePlugins: { preflight: false },
        theme: {
            extend: {
                fontFamily: {
                    sans: ['ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif']
                },
                colors: {
                    laundry: {
                        ink: '#17324F',
                        ocean: '#174F96',
                        teal: '#2563EB',
                        aqua: '#55AEE8',
                        mist: '#F4F8FD'
                    }
                },
                boxShadow: {
                    soft: '0 6px 24px rgba(35, 78, 135, .055)',
                    panel: '0 10px 35px rgba(29, 69, 124, .075)'
                }
            }
        }
    };
</script>
<script src="https://cdn.tailwindcss.com"></script>

{{-- Stylesheet tidak lagi dipanggil dari file CSS atau Vite. --}}
<x-layout.styles />

<script>
    /* Desktop selalu dimulai dengan sidebar terbuka agar seluruh nama menu terbaca.
       Ciutkan hanya melalui tombol logo pada sesi halaman yang sedang aktif. */
    (function () {
        document.documentElement.classList.remove('is-sidebar-collapsed');
        try {
            localStorage.removeItem('laundryku-sidebar');
        } catch (error) {
            // Penyimpanan lokal mungkin tidak tersedia pada mode privat.
        }
    })();
</script>

{{-- Vite hanya menangani JavaScript aplikasi, tidak ada input CSS. --}}
@vite(['resources/js/app.js'])
