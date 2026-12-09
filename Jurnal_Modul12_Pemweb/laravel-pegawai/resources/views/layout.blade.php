<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Employee Management</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('pegawai.index') }}" class="brand">
            Employee Management
        </a>
        <span class="nav-info">Pemrograman Web | Modul 12</span>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        Praktikum Pemrograman Web &bull; Laravel MVC & MySQL
    </footer>

</body>
</html>