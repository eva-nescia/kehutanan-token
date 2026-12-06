<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Satu Data Kehutanan - Kementerian Kehutanan Republik Indonesia</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            forest: {
              DEFAULT: '#0F382A',
              light: '#E8F5E9',
              accent: '#2E7D32',
              hover: '#09241b'
            }
          },
          fontFamily: {
            sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
          }
        }
      }
    }
  </script>
<style>
    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background-color: #FFFFFF;
      color: #1F2937;
    }
  </style>
<!-- 1. Header -->
<header class="w-full bg-[#0F382A] text-white">
<div class="max-w-[1440px] mx-auto px-8 h-20 flex items-center justify-between gap-6">
<!-- Logo + Ministry Emblem / Branding -->
<a class="flex items-center gap-3.5 shrink-0" href="#">
<div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center border border-white/20">
<span class="material-symbols-outlined text-white text-[24px]">forest</span>
</div>
<div class="flex flex-col">
<span class="text-lg font-bold tracking-tight text-white leading-tight">Satu Data Kehutanan</span>
<span class="text-xs text-gray-300 font-normal">Kementerian Kehutanan Republik Indonesia</span>
</div>
</a>
<!-- Navigation Links -->
<nav class="hidden md:flex items-center gap-8 text-[15px] font-medium text-gray-200">
<a class="text-white hover:text-white transition-colors" href="#">Beranda</a>
<a class="hover:text-white transition-colors" href="#katalog-data">Katalog Data</a>

<a class="hover:text-white transition-colors" href="#tentang">Tentang</a>
</nav>
<!-- Header Search Bar -->
<div class="relative w-64 lg:w-72">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[18px]">search</span>
<input class="w-full bg-white/10 text-white placeholder-gray-300 text-sm rounded-lg pl-10 pr-4 py-2 border border-white/20 focus:outline-none focus:bg-white focus:text-gray-900 focus:placeholder-gray-400 focus:border-white transition-all" placeholder="Cari data..." type="text">
</div>
</div>
</header>
<!-- 2. Slim Notice Bar -->
<aside class="w-full bg-[#F3F4F6] border-b border-gray-200 py-2.5 px-8">
<div class="max-w-[1440px] mx-auto flex items-center justify-center gap-2 text-center text-[13.5px] text-gray-700">
<span class="material-symbols-outlined text-gray-500 text-[18px]">info</span>
<span>Portal ini menggantikan <span class="font-semibold text-gray-900">forestix.nebulasolution.net</span> dan <span class="font-semibold text-gray-900">statistik.kehutanan.go.id</span>. Alamat lama akan dialihkan otomatis ke sini.</span>
</div>
</aside>

@yield('content')

<footer class="w-full bg-[#0F382A] text-white mt-auto" id="tentang">
<div class="max-w-[1440px] mx-auto px-8 py-12">
<div class="grid grid-cols-1 md:grid-cols-3 gap-10">
<!-- Column 1: Ministry Info -->
<div>
<h3 class="text-base font-bold text-white tracking-tight">Kementerian Kehutanan Republik Indonesia</h3>
<p class="text-sm text-gray-300 mt-2 leading-relaxed">
            Portal resmi penyedia data statistik dan spasial kehutanan nasional untuk kepentingan publik, penelitian, dan kebijakan.
          </p>
</div>
<!-- Column 2: Contact Info -->
<div>
<h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider">Kontak Resmi</h4>
<address class="mt-2.5 not-italic text-sm text-gray-300 space-y-1 leading-relaxed">
<p>Gedung Manggala Wanabakti Blok I Lt. 2</p>
<p>Jl. Gatot Subroto, Senayan, Jakarta Pusat 10270</p>
<p class="pt-1">Email: <a class="text-white hover:underline" href="mailto:satudata@kehutanan.go.id">satudata@kehutanan.go.id</a></p>
<p>Telepon: (021) 5730191</p>
</address>
</div>
<!-- Column 3: Helpful Links -->
<div>
<h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider">Tautan Bantuan</h4>
<ul class="mt-2.5 space-y-2 text-sm text-gray-300">
<li><a class="hover:text-white transition-colors" href="#">Kebijakan Privasi</a></li>
<li><a class="hover:text-white transition-colors" href="#">Syarat Penggunaan</a></li>
<li><a class="hover:text-white transition-colors" href="#">Bantuan &amp; Panduan</a></li>
<li><a class="hover:text-white transition-colors" href="#">Portal Satu Data Indonesia</a></li>
</ul>
</div>
</div>
<!-- Copyright Notice -->
<div class="mt-10 pt-6 border-t border-white/10 text-center text-xs text-gray-400">
        © 2025 Kementerian Kehutanan Republik Indonesia. Hak Cipta Dilindungi Undang-Undang.
      </div>
</div>
</footer>


</body></html>