<main class="dashboard">
    <header class="dashboard__heading">
        <h1>Moje grupy</h1>
    </header>

    <div class="bill-layout">
        <section class="bill-card" aria-labelledby="create-group-heading">
            <h2 id="create-group-heading">Utwórz grupę</h2>
            <?php if ($error !== null): ?>
                <p class="form-message form-message--error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form class="bill-form" action="/groups" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Csrf::token()) ?>">
                <label for="group-name">Nazwa</label>
                <input id="group-name" name="name" maxlength="150" value="<?= htmlspecialchars($name) ?>"
                       placeholder="np. Mieszkanie" required>
                <label for="group-description">Opis (opcjonalnie)</label>
                <textarea id="group-description" name="description" rows="3"
                          maxlength="500"><?= htmlspecialchars($description) ?></textarea>
                <button type="submit">Utwórz grupę</button>
            </form>
        </section>

        <section aria-labelledby="group-list-heading">
            <h2 id="group-list-heading">Twoje grupy</h2>
            <?php if ($groups === []): ?>
                <p>Nie masz jeszcze grup. Utwórz pierwszą, korzystając z formularza.</p>
            <?php else: ?>
                <ul class="bill-history">
                    <?php foreach ($groups as $group): ?>
                        <li class="bill-card group-card">
                            <h3><a href="/groups/<?= $group->getId() ?>"><?= htmlspecialchars($group->getName()) ?></a></h3>
                            <?php if ($group->getDescription() !== null): ?>
                                <p><?= htmlspecialchars($group->getDescription()) ?></p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</main>
