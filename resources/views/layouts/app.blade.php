<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title>Satu Data Kehutanan - Kementerian Kehutanan Republik Indonesia</title>
        <link href="https://fonts.googleapis.com" rel="preconnect">
        <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap"
            rel="stylesheet">
        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
            rel="stylesheet">
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            "surface-container-low": "#f2f3ff",
                            "surface-container-lowest": "#ffffff",
                            "outline-variant": "#c1c8c3",
                            "primary-container": "#0f382a",
                            "primary": "#002217",
                            "secondary-container": "#82f5c1",
                            "secondary": "#006c4a",
                            "secondary-fixed": "#85f8c4",
                            "on-primary-container": "#79a28f",
                            "on-secondary-container": "#00714e",
                            "outline": "#717974",
                            "surface-container-high": "#e2e7ff",
                            "on-surface": "#131b2e",
                            "surface": "#faf8ff",
                            "surface-container": "#eaedff",
                            "on-primary": "#ffffff",
                            "on-surface-variant": "#414844",
                            "error": "#ba1a1a",
                            forest: {
                                DEFAULT: '#0F382A',
                                light: '#E8F5E9',
                                accent: '#2E7D32',
                                hover: '#09241b',
                            },
                        },
                        fontFamily: {
                            sans: ["Plus Jakarta Sans", "sans-serif"],
                            mono: ["JetBrains Mono", "monospace"],
                        },
                    },
                },
            }
        </script>
        <style>
            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
                background-color: #FFFFFF;
                color: #1F2937;
            }
        </style>
    </head>
    <body>
        <header class="w-full bg-[#0F382A] text-white">
            <div class="mx-auto flex h-20 max-w-[1440px] items-center justify-between gap-6 px-8">
                <a class="flex shrink-0 items-center gap-3.5" href="#">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10">
                        <span class="material-symbols-outlined text-[24px] text-white">forest</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-lg font-bold leading-tight tracking-tight text-white">Satu Data Kehutanan</span>
                        <span class="text-xs font-normal text-gray-300">Kementerian Kehutanan Republik Indonesia</span>
                    </div>
                </a>

                <nav class="hidden items-center gap-8 text-[15px] font-medium text-gray-200 md:flex">
                    <a class="hover:text-white transition-colors" href="{{ route('home') }}">Beranda</a>
                    <a class="hover:text-white transition-colors" href="{{ route('katalog') }}">Katalog Data</a>
                    <a class="transition-colors hover:text-white" href="#tentang">Tentang</a>
                </nav>

                <form action="{{ route('katalog') }}" method="GET" class="relative w-64 lg:w-72">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[18px]">search</span>
                    <input name="q" class="w-full bg-white/10 text-white placeholder-gray-300 text-sm rounded-lg pl-10 pr-4 py-2 border border-white/20 focus:outline-none focus:bg-white focus:text-gray-900 focus:placeholder-gray-400 focus:border-white transition-all" placeholder="Cari data..." type="text">
                </form>
            </div>
        </header>

        <aside class="w-full border-b border-gray-200 bg-[#F3F4F6] px-8 py-2.5">
            <div class="mx-auto flex max-w-[1440px] items-center justify-center gap-2 text-center text-[13.5px] text-gray-700">
                <span class="material-symbols-outlined text-[18px] text-gray-500">info</span>
                <span>
                    Portal ini menggantikan
                    <span class="font-semibold text-gray-900">forestix.nebulasolution.net</span>
                    dan
                    <span class="font-semibold text-gray-900">statistik.kehutanan.go.id</span>.
                    Alamat lama akan dialihkan otomatis ke sini.
                </span>
            </div>
        </aside>

        @yield('content')

        <footer class="mt-auto w-full bg-[#0F382A] text-white" id="tentang">
            <div class="mx-auto max-w-[1440px] px-8 py-12">
                <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                    <div>
                        <h3 class="text-base font-bold tracking-tight text-white">
                            Kementerian Kehutanan Republik Indonesia
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                            Portal resmi penyedia data statistik dan spasial kehutanan nasional untuk kepentingan publik,
                            penelitian, dan kebijakan.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-200">Kontak Resmi</h4>
                        <address class="mt-2.5 space-y-1 text-sm leading-relaxed text-gray-300 not-italic">
                            <p>Gedung Manggala Wanabakti Blok I Lt. 2</p>
                            <p>Jl. Gatot Subroto, Senayan, Jakarta Pusat 10270</p>
                            <p class="pt-1">
                                Email:
                                <a class="text-white hover:underline" href="mailto:satudata@kehutanan.go.id">
                                    satudata@kehutanan.go.id
                                </a>
                            </p>
                            <p>Telepon: (021) 5730191</p>
                        </address>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-200">Tautan Bantuan</h4>
                        <ul class="mt-2.5 space-y-2 text-sm text-gray-300">
                            <li><a class="transition-colors hover:text-white" href="#">Kebijakan Privasi</a></li>
                            <li><a class="transition-colors hover:text-white" href="#">Syarat Penggunaan</a></li>
                            <li><a class="transition-colors hover:text-white" href="#">Bantuan &amp; Panduan</a></li>
                            <li><a class="transition-colors hover:text-white" href="#">Portal Satu Data Indonesia</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 border-t border-white/10 pt-6 text-center text-xs text-gray-400">
                    © 2025 Kementerian Kehutanan Republik Indonesia. Hak Cipta Dilindungi Undang-Undang.
                </div>
            </div>
        </footer>
    </body>
</html>
