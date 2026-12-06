<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isHome = $currentPath === '/';
$isDashboard = $currentPath === '/dashboard';
$isBillHistory = $currentPath === '/bills/history';
$isGroups = $currentPath === '/groups' || str_starts_with($currentPath, '/groups/');
$isLoggedIn = isset($_SESSION['user']);
$isAuthPage = in_array($template, ['login', 'register'], true);
$bodyClass = $isAuthPage ? 'auth-shell' : ($isLoggedIn ? 'app-shell' : '');
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'SplitBill') ?></title>
    <script>
        (function () {
            const storageKey = 'theme';
            let savedTheme = null;

            try {
                savedTheme = localStorage.getItem(storageKey);
            } catch (error) {
                savedTheme = null;
            }

            const hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
            const systemPrefersDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            document.documentElement.dataset.theme = hasSavedTheme
                ? savedTheme
                : (systemPrefersDark ? 'dark' : 'light');
        })();
    </script>
    <link rel="stylesheet" href="/styles/dashboard.css?v=<?= (int) filemtime(dirname(__DIR__) . '/styles/dashboard.css') ?>">
</head>
<body<?= $bodyClass !== '' ? ' class="' . $bodyClass . '"' : '' ?>>
    <header class="site-header">
        <div class="site-nav">
            <?php if (!$isAuthPage): ?>
                <a class="site-logo" href="/">Split<span>Bill</span></a>
                <nav class="site-nav__links" aria-label="Główna nawigacja">
                    <a href="/"<?= $isHome ? ' class="is-active" aria-current="page"' : '' ?>><?= $isLoggedIn ? 'Pulpit' : 'Start' ?></a>
                    <a href="/groups"<?= $isGroups ? ' class="is-active" aria-current="' . ($currentPath === '/groups' ? 'page' : 'location') . '"' : '' ?>>Moje grupy</a>
                    <a href="/dashboard"<?= $isDashboard ? ' class="is-active" aria-current="page"' : '' ?>>Podziel rachunek</a>
                    <a href="/bills/history"<?= $isBillHistory ? ' class="is-active" aria-current="page"' : '' ?>>Historia rachunków</a>
                    <?php if (!$isLoggedIn): ?>
                        <a href="/login">Logowanie</a>
                        <a href="/register">Rejestracja</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
            <div class="site-nav__actions">
                <?php if ($isLoggedIn): ?>
                    <form class="site-nav__logout" action="/logout" method="post">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Csrf::token()) ?>">
                        <button type="submit">Wyloguj</button>
                    </form>
                <?php endif; ?>
                <button
                    class="theme-toggle"
                    type="button"
                    aria-label="Włącz ciemny motyw"
                    aria-pressed="false"
                    title="Zmień motyw"
                >
                    <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>
                    </svg>
                    <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>
    <?= $content ?>
    <script src="/js/theme.js?v=<?= (int) filemtime(dirname(__DIR__) . '/js/theme.js') ?>" defer></script>
</body>
</html>
