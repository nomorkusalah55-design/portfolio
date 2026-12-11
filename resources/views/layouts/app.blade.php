<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul') - Portfolio Fajri</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-paper text-black antialiased">

    @php
        $menu = [
            ['/', 'Beranda', '/'],
            ['/tentang', 'Tentang', 'tentang*'],
            ['/proyek', 'Proyek', 'proyek*'],
            ['/jurnal', 'Jurnal', 'jurnal*'],
            ['/galeri', 'Galeri', 'galeri*'],
            ['/akun', 'Akun', 'akun*'],
            ['/sertifikat', 'Sertifikat', 'sertifikat*'],
        ];
    @endphp

    <header class="sticky top-0 z-40 px-4 pt-4">
        <div class="mx-auto max-w-5xl">
            <div class="flex items-center justify-between rounded-full border-2 border-black bg-white py-2 pl-2 pr-3 shadow-[4px_4px_0_#000]">
                <a href="/" class="-rotate-2 rounded-full border-2 border-black bg-sun px-4 py-1 text-lg font-extrabold">fajri.</a>

                <nav class="hidden items-center gap-1 md:flex">
                    @foreach ($menu as [$url, $label, $pola])
                        <a href="{{ $url }}"
                           class="rounded-full px-3 py-1.5 text-sm font-semibold transition-colors {{ request()->is($pola) ? 'bg-black text-white' : 'hover:bg-paper' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    @auth
                        <a href="/admin"
                           class="rounded-full border-2 border-black bg-pink px-3 py-1 text-sm font-bold">
                            Admin
                        </a>
                    @endauth
                </nav>

                <button id="menu-tombol" type="button" aria-label="Buka menu"
                        class="rounded-full border-2 border-black p-2 md:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <nav id="menu-mobile"
                 class="mt-3 hidden rounded-3xl border-2 border-black bg-white p-3 shadow-[4px_4px_0_#000] md:hidden">
                <div class="flex flex-col gap-1">
                    @foreach ($menu as [$url, $label, $pola])
                        <a href="{{ $url }}"
                           class="rounded-xl px-4 py-2 font-semibold {{ request()->is($pola) ? 'bg-black text-white' : 'hover:bg-paper' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    @auth
                        <a href="/admin" class="rounded-xl bg-pink px-4 py-2 font-bold">Admin</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">
        @yield('isi')
    </main>

    <footer class="mx-auto max-w-5xl px-6 pb-10 pt-4">
        <div class="flex flex-col items-start justify-between gap-3 border-t-2 border-black pt-6 text-sm sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} Muhammad Fajri Sumbowo</p>
            <a href="https://www.instagram.com/pajeksssz_/" target="_blank" rel="noopener noreferrer"
               class="font-semibold underline decoration-2 underline-offset-4 hover:bg-sun">
                @pajeksssz_
            </a>
        </div>
    </footer>

</body>
</html>