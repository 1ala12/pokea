<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'PokeAtlas')</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<style>
    .banner {
        background-image: url('{{ file_exists(public_path("banner.jpg")) ? asset("banner.jpg") : "/banner.jpg" }}');
        background-size: cover; background-position: center;
    }
</style>
</head>
<body class="bg-gray-100">
    @include('partials.nav')
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>
