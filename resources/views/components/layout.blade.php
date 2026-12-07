<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Můj osobní blog</title>
    @vite(['resources/css/style-blog.css'])
</head>
<body>

<header>
    <h1>Můj Blog</h1>
    <p>Místo pro myšlenky, nápady a zážitky ze světa.</p>
</header>
<nav>
    <a href="/">Domů</a>
    <a href="#">O mně</a>
    <a href="#">Kontakt</a>
    <a href="/vytvorit-prispevek">Přidat příspěvek</a>
</nav>
    <main class="container">
        {{ $slot }}
    </main>

<footer>
    <p>&copy; 2026 Můj Blog. Všechna práva vyhrazena.</p>
</footer>
</body>
</html>
