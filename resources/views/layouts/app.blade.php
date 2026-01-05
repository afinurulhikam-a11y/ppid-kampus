<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPID Politeknik Negeri Semarang')</title>
    @vite(['resources/css/homepage.css', 'resources/js/homepage.js'])
</head>
<body>
    @include('partials.header')
    <main>@yield('content')</main>
    @include('partials.footer')
</body>
</html>
