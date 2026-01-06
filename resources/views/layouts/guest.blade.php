<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIAKAD - School Academic Information System for Elementary, Junior High, and Senior High Schools">
    <title>@yield('title', 'SIAKAD - School Academic Information System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 min-h-screen">
    @yield('content')
    @stack('scripts')
</body>
</html>
