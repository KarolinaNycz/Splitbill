<main class="dashboard">
    <header class="dashboard__heading">
        <h1>Podziel rachunek</h1>
        <p>Wpisz dane, a SplitBill obliczy kwotę dla każdej osoby.</p>
    </header>

    <div class="bill-layout">
        <section class="bill-card" aria-labelledby="bill-form-heading">
            <h2 id="bill-form-heading">Dodaj rachunek</h2>

            <?php if (!empty($error)): ?>
                <p class="form-message form-message--error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form class="bill-form" action="/dashboard" method="post">
                <label for="bill-name">Za co?</label>
                <input id="bill-name" name="bill_name" type="text" maxlength="150"
                       value="<?= htmlspecialchars((string) $billName) ?>"
                       placeholder="np. pizza" required>

                <label for="people-count">Ile osób?</label>
                <input id="people-count" name="people_count" type="number" min="1" step="1"
                       value="<?= htmlspecialchars((string) $peopleCount) ?>"
                       placeholder="np. 4" required>

                <label for="total-amount">Kwota rachunku</label>
                <input id="total-amount" name="total_amount" type="number" min="0.01" step="0.01"
                       value="<?= htmlspecialchars((string) $totalAmount) ?>"
                       placeholder="np. 120.00" required>

                <label for="bill-currency">Waluta</label>
                <select id="bill-currency" name="currency">
                    <?php foreach (\App\Model\Currency::cases() as $option): ?>
                        <option value="<?= $option->value ?>"<?= $option === $currency ? ' selected' : '' ?>>
                            <?= $option->value ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Podziel rachunek</button>
            </form>
        </section>

        <?php if ($amountPerPerson !== null): ?>
            <section class="bill-result" aria-live="polite">
                <p class="bill-result__label">Każda osoba płaci</p>
                <p class="bill-result__amount"><?= number_format($amountPerPerson, 2, ',', ' ') ?> <?= $currency->displayUnit() ?></p>
                <p>
                    <?= htmlspecialchars((string) $billName) ?>:
                    <?= number_format((float) $totalAmount, 2, ',', ' ') ?> <?= $currency->displayUnit() ?> /
                    <?= (int) $peopleCount ?> <?= (int) $peopleCount === 1 ? 'osoba' : 'osób' ?>
                </p>
                <?php if ($canSave): ?>
                    <form action="/dashboard/save" method="post">
                        <input type="hidden" name="save_token" value="<?= htmlspecialchars($saveToken) ?>">
                        <button type="submit">Zapisz do historii</button>
                    </form>
                <?php else: ?>
                    <p><a href="/login">Zaloguj się, aby zapisać rachunek</a></p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>
