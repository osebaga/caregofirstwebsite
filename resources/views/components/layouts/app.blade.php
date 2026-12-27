@extends('layouts.app')
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usimamizi wa Stoki</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex">
        <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
            <h4 class="text-center mb-4">STOCK MANAGER</h4>
            <div class="nav flex-column">
                <a href="/categories" class="nav-link text-white">Jamii (Categories)</a>
                <a href="/products" class="nav-link text-white mt-2">Bidhaa (Products)</a>
                <a href="/customers" class="nav-link text-white mt-2 bg-primary rounded">Wateja (Customers)</a>
            </div>
        </div>

        <div class="flex-grow-1 p-4">

            @yield('content')

            @if(isset($slot))
                {{ $slot }}
            @endif

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
