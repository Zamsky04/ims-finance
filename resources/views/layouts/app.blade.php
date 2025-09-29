<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $title ?? 'IMS Finance' }}</title>

  {{-- Tailwind 4.1 (CLI output) --}}
  @vite(['resources/js/app.js', 'resources/css/app.css'])
  @livewireStyles
  <style>
    :root{
      --color-primary-50:#fff1f2; --color-primary-100:#ffe4e6; --color-primary-200:#fecdd3;
      --color-primary-300:#fda4af; --color-primary-400:#fb7185; --color-primary-500:#f43f5e;
      --color-primary-600:#e11d48; --color-primary-700:#be123c; --color-primary-800:#9f1239; --color-primary-900:#881337;
    }
    .bg-primary-50{ background: var(--color-primary-50) }
    .bg-primary-100{ background: var(--color-primary-100) }
    .bg-primary-600{ background: var(--color-primary-600) }
    .bg-primary-700{ background: var(--color-primary-700) }
    .text-primary-700{ color: var(--color-primary-700) }
    .border-primary-200{ border-color: var(--color-primary-200) }
    .hover\:bg-primary-700:hover{ background: var(--color-primary-700) }
    .focus\:ring-primary-500:focus{ box-shadow: 0 0 0 3px rgba(244,63,94,.3) }
  </style>
</head>
<body class="min-h-dvh bg-gradient-to-b from-white to-slate-50 text-slate-800 antialiased">

  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/80 backdrop-blur">
    <div class="max-w-6xl mx-auto h-14 flex items-center justify-between px-4">
      <a href="{{ route('home') }}" class="font-extrabold">IMS Finance</a>
      <nav class="text-sm flex items-center gap-4">
        <a class="hover:underline" href="{{ route('home') }}">Calculator</a>
        <a class="hover:underline" href="{{ route('reports') }}">Reports</a>
        <a class="hover:underline" href="https://tailwindcss.com" target="_blank">Tailwind 4</a>
      </nav>
    </div>
  </header>

  <main class="px-4 py-8">
    {{ $slot ?? '' }}
  </main>

  <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    © {{ date('Y') }} IMS Finance — Demo
  </footer>

  @livewireScripts
</body>
</html>
