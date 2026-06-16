<html>
<head>
    <title>Présentation des plus beaux membres de la Fab</title>
</head>
<body>
    <nav>
        <a href="/">Accueil</a>
    </nav>

    <main>
        @section('sidebar')
        This is the master sidebar. (la doc quoi)
        @show

        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer>
        <p>© 2026 - Solution du S</p>
    </footer>
</body>
</html>