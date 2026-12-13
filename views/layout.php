
<?php
use App\Core\Security;

$user = $_SESSION['user'] ?? null;
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isActive = static function (string $path) use ($currentPath): string {
    if ($path === '/') return $currentPath === '/' ? ' active' : '';
    return str_starts_with($currentPath, $path) ? ' active' : '';
};
?>
<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Security::e($_ENV['APP_NAME'] ?? 'MeteoClima') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<div class="shell">

    <aside class="sidebar">
        <a class="brand" href="/">
            <span class="brand-icon">✦</span>
            <span>
                Meteo<span class="accent">Clima</span>
                <small>CLIMATE INTELLIGENCE</small>
            </span>
        </a>

        <nav>
            <small class="nav-label">MENIU PRINCIPAL</small>

            <a href="/" class="nav-link<?= $isActive('/') ?>" <?= $currentPath === '/' ? 'aria-current="page"' : '' ?>>◫ <span>Dashboard</span></a>
            <a href="/locations" class="nav-link<?= $isActive('/locations') ?>" <?= $isActive('/locations') ? 'aria-current="page"' : '' ?>>⌖ <span>Localități</span></a>
            <a href="/archive" class="nav-link<?= $isActive('/archive') ?>" <?= $isActive('/archive') ? 'aria-current="page"' : '' ?>>▤ <span>Arhivă climatică</span></a>
            <a href="/alerts" class="nav-link<?= $isActive('/alerts') ?>" <?= $isActive('/alerts') ? 'aria-current="page"' : '' ?>>◉ <span>Alerte meteo</span></a>
            <a href="/import" class="nav-link<?= $isActive('/import') ?>" <?= $isActive('/import') ? 'aria-current="page"' : '' ?>>⇧ <span>Import date</span></a>
            <a href="/account/token" class="nav-link<?= $isActive('/account/token') ?>" <?= $isActive('/account/token') ? 'aria-current="page"' : '' ?>>⌘ <span>API Token</span></a>
        </nav>

        <div class="sidebar-bottom">
            <div class="status-dot"></div>
            <span>Serviciu meteo</span>
            <b>Activ</b>
        </div>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <span class="eyebrow">CENTRU DE MONITORIZARE</span>
                <div class="top-title">
                    Bun venit<?= $user ? 'ă, ' . Security::e($user['name']) : '' ?>
                </div>
            </div>

            <div class="top-actions">
                <button class="icon-btn" id="themeToggle" aria-label="Schimbă tema">◐</button>

                <?php if ($user): ?>
                    <span class="user-pill"><?= Security::e($user['role']) ?></span>

                    <form method="post" action="/logout">
                        <input type="hidden" name="_csrf" value="<?= Security::csrfToken() ?>">
                        <button class="btn btn-ghost">Ieșire</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-ghost" href="/login">Autentificare</a>
                    <a class="btn btn-primary" href="/register">Cont nou</a>
                <?php endif; ?>
            </div>
        </header>

        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="flash" role="status">
                <?= Security::e($_SESSION['flash']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <div class="content">
            <?= $content ?>
        </div>

        <footer>
            METEOCLIMA · PROIECT FINAL PROGRAMARE WEB II
            <span>Date meteo prin Open-Meteo</span>
        </footer>

    </main>
</div>

<script src="/assets/app.js" defer></script>
</body>
</html>
