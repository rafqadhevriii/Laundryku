<!DOCTYPE html>
<html lang="id">
<head>
    <x-layout.head />
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-6xl flex-col items-center justify-center px-6 py-14">
        <div class="mb-10 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 text-2xl font-extrabold text-white shadow-lg shadow-blue-600/20">
            L
        </div>

        <p class="mb-3 text-xs font-bold uppercase tracking-[0.24em] text-blue-600">Laundryku</p>
        <h1 class="max-w-2xl text-center text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
            Kelola laundry lebih mudah, rapi, dan terukur.
        </h1>
        <p class="mt-5 max-w-xl text-center text-base leading-7 text-slate-500">
            Semua proses usaha laundry dalam satu tempat, mulai dari pesanan,
            pelanggan, pembayaran, hingga laporan operasional.
        </p>

        <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                    Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                    Masuk ke Laundryku
                </a>
                @if (! \App\Models\User::exists())
                    <a href="{{ route('setup.create') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                        Setup Usaha
                    </a>
                @endif
            @endauth
        </div>

        <div class="mt-16 grid w-full gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-600">01</div>
                <h2 class="font-bold text-slate-900">Pesanan terkelola</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Pantau setiap pesanan dan status pengerjaannya.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 font-bold text-sky-600">02</div>
                <h2 class="font-bold text-slate-900">Pembayaran tercatat</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Catat transaksi dan pantau pemasukan usaha.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 font-bold text-indigo-600">03</div>
                <h2 class="font-bold text-slate-900">Laporan praktis</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Lihat ringkasan operasional dalam satu dashboard.</p>
            </div>
        </div>
    </main>
</body>
</html>
