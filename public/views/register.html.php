<main class="auth-page">
    <a class="auth-brand" href="/">Split<span>Bill</span></a>
    <section class="auth-card" aria-labelledby="register-heading">
        <h1 id="register-heading">Utwórz konto</h1>
        <p class="auth-card__description">Rejestracja zajmie tylko chwilę.</p>

        <?php if (!empty($error)): ?>
            <p class="form-message form-message--error" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form class="auth-form" action="/register" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Csrf::token()) ?>">
            <label for="display-name">Nazwa wyświetlana (opcjonalnie)</label>
            <input id="display-name" name="display_name" maxlength="50" autocomplete="nickname"
                   value="<?= htmlspecialchars($displayName ?? '') ?>" placeholder="np. Kasia W.">
            <small>Tak zobaczą Cię osoby w Twoich grupach.</small>

            <label for="email">Adres e-mail</label>
            <input id="email" name="email" type="email" value="<?= htmlspecialchars($email ?? '') ?>" autocomplete="email" required>

            <label for="password">Hasło</label>
            <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" required>
            <small>Minimum 6 znaków.</small>

            <label for="password-repeat">Powtórz hasło</label>
            <input id="password-repeat" name="password_repeat" type="password" minlength="6" autocomplete="new-password" required>

            <button type="submit">Zarejestruj się</button>
        </form>

        <p class="auth-card__footer">Masz już konto? <a href="/login">Zaloguj się</a></p>
    </section>
</main>
