<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @section('title')
            Simple Task Management
        @show
    </title>
    @vite('resources/css/app.css')
    @livewireStyles
    @stack('head')
</head>

<body>
    <main class="container mx-auto px-4 py-10">
        @yield('content')
    </main>
    @vite('resources/js/app.js')
    @livewireScripts
    @stack('foot')
</body>

</html>
