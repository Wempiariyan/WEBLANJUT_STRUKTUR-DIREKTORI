<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h1>Website Laravel</h1>
        <nav>
            <a href="/">Home</a> |
            <a href="/about">About</a> |
            <a href="/contact">Contact</a> |
            <a href="/biodata">Biodata</a>
        </nav>
        <hr>
    </header>

    <div class="content">
        @yield('content')
    </div>

    <footer>
        <hr>
        <p>&copy; 2025 Belajar Laravel</p>
    </footer>
</body>
</html>
