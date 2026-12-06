<main class="auth-page">
    <a class="auth-brand" href="/">Split<span>Bill</span></a>
    <section class="auth-card" aria-labelledby="login-heading">
        <h1 id="login-heading"><?= htmlspecialchars($formHeading) ?></h1>
        <p class="auth-card__description">Wpisz dane podane podczas rejestracji.</p>
        <?php if (!empty($_SESSION['success'])): ?>
            <p class="form-message form-message--success" role="status">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </p>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <p class="form-message form-message--error" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form class="auth-form" action="/login" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Csrf::token()) ?>">
            <label for="email">Adres e-mail</label>
            <input id="email" name="email" type="email" value="<?= htmlspecialchars($email ?? '') ?>" autocomplete="email" required>
            <label for="password">Hasło</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit">Zaloguj się</button>
        </form>
        <p class="auth-card__footer">Nie masz konta? <a href="/register">Zarejestruj się</a></p>
    </section>
</main>
