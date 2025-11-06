<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tiket Bus AKAP</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
  </head>
  <body class="bg-white text-slate-700 dark:bg-black dark:text-slate-100">
    <div class="min-h-screen flex flex-col">
    <nav class="sticky top-0 z-50 bg-white/95 dark:bg-slate-900/80 backdrop-blur shadow-sm">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-14">
          <a href="/" class="font-semibold text-slate-800 dark:text-slate-100">Tiket Bus AKAP</a>
          <button type="button" id="navToggle" class="md:hidden inline-flex items-center justify-center rounded p-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" aria-controls="mobileMenu" aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <div class="hidden md:flex items-center gap-4 text-sm">
            <a class="hover:text-blue-600 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded px-2 py-1" href="/">Beranda</a>
            <a class="hover:text-blue-600 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded px-2 py-1" href="/kelas-bus">Kelas Bus</a>
            <a class="hover:text-blue-600 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded px-2 py-1" href="/harga">Daftar Harga</a>
            <a class="hover:text-blue-600 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded px-2 py-1" href="/pesan">Pesan Tiket</a>
            <a class="hover:text-blue-600 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded px-2 py-1" href="/pemesanans">Rekap</a>
            <button id="themeToggle" class="ml-2 inline-flex items-center gap-1 rounded px-2 py-1 ring-1 ring-slate-300 hover:bg-slate-50 active:scale-[0.99] transition" type="button" title="Toggle dark mode"><span class="not-sr-only" id="themeIcon">🌙</span></button>
          </div>
        </div>
          <div id="mobileMenu" class="md:hidden hidden pb-3">
          <div class="flex flex-col gap-2 text-sm pt-2 border-t">
            <a class="block hover:text-blue-600 dark:text-slate-100 px-2 py-2 rounded hover:bg-slate-50 dark:hover:bg-slate-800" href="/">Beranda</a>
            <a class="block hover:text-blue-600 dark:text-slate-100 px-2 py-2 rounded hover:bg-slate-50 dark:hover:bg-slate-800" href="/kelas-bus">Kelas Bus</a>
            <a class="block hover:text-blue-600 dark:text-slate-100 px-2 py-2 rounded hover:bg-slate-50 dark:hover:bg-slate-800" href="/harga">Daftar Harga</a>
            <a class="block hover:text-blue-600 dark:text-slate-100 px-2 py-2 rounded hover:bg-slate-50 dark:hover:bg-slate-800" href="/pesan">Pesan Tiket</a>
            <a class="block hover:text-blue-600 dark:text-slate-100 px-2 py-2 rounded hover:bg-slate-50 dark:hover:bg-slate-800" href="/pemesanans">Rekap</a>
            <button id="themeToggleMobile" class="block text-left px-2 py-2 rounded ring-1 ring-slate-300 dark:text-slate-100 hover:bg-slate-50 dark:hover:bg-slate-800 active:scale-[0.99] transition mt-2" type="button">Toggle Mode</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
      @yield('content')
    </main>

    <footer class="border-t bg-white dark:bg-slate-900">
      <div class="max-w-6xl mx-auto px-4 py-6 text-xs text-slate-500 dark:text-slate-400">&copy; {{ date('Y') }} Tiket Bus AKAP</div>
    </footer>
    </div>

    <script>
      const btn = document.getElementById('navToggle');
      const menu = document.getElementById('mobileMenu');
      btn && btn.addEventListener('click', () => {
        const isHidden = menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(isHidden));
      });

      // Dark mode toggle with localStorage persistence
      const root = document.documentElement;
      const themeBtn = document.getElementById('themeToggle');
      const themeBtnM = document.getElementById('themeToggleMobile');
      const icon = document.getElementById('themeIcon');
      function applyTheme(mode){
        if(mode==='dark'){ root.classList.add('dark'); icon && (icon.textContent='☀️'); }
        else { root.classList.remove('dark'); icon && (icon.textContent='🌙'); }
      }
      const saved = localStorage.getItem('theme');
      if(saved){ applyTheme(saved); }
      else if(window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches){ applyTheme('dark'); }
      themeBtn && themeBtn.addEventListener('click', ()=>{
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        icon && (icon.textContent = isDark ? '☀️' : '🌙');
      });
      themeBtnM && themeBtnM.addEventListener('click', ()=>{
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        icon && (icon.textContent = isDark ? '☀️' : '🌙');
      });
    </script>
  </body>
  </html>
