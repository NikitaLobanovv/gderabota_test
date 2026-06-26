<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Поиск мест')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; }
        .nav-link { @apply text-indigo-600 hover:text-indigo-900 font-semibold transition-colors; }
        .nav-link.active { @apply text-indigo-900 border-b-2 border-indigo-600 pb-px; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

    <main class="max-w-5xl mx-auto px-6 py-8">
        @yield('content')
    </main>

</body>
</html>
