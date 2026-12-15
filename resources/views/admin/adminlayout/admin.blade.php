<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rise Community | Home')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('admin.adminlayout.nav-admin')

    @yield('content')

    @include('admin.adminlayout.foot-admin')
</body>
</html>