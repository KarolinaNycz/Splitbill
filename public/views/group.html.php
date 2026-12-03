<?php
use App\Csrf;
use App\Model\Currency;

$timezone = new DateTimeZone('Europe/Warsaw');
$createdAt = $group->getCreatedAt()->setTimezone($timezone);
$groupPath = '/groups/' . $group->getId();
$csrfToken = htmlspecialchars(Csrf::token());
$memberLabel = static fn (int $id): string => $id === $userId
    ? 'Ty'
    : ($members[$id] ?? 'Uczestnik');
?>
<main class="dashboard">
    <header class="dashboard__heading">
        <a href="/groups">← Moje grupy</a>
        <h1 class="group-title"><?= htmlspecialchars($group->getName()) ?></h1>
        <p><a href="#add-expense">Dodaj wydatek</a></p>
    </header>

    <?php if ($error !== null): ?>
        <p class="form-message form-message--error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <section class="bill-card group-card" aria-labelledby="group-details-heading">
        <h2 id="group-details-heading">Szczegóły grupy</h2>
        <?php if ($group->getDescription() !== null): ?>
            <p><?= htmlspecialchars($group->getDescription()) ?></p>
        <?php endif; ?>
        <p>Utworzono: <time datetime="<?= $createdAt->format(DATE_ATOM) ?>"><?= $createdAt->format('d.m.Y') ?></time></p>
    </section>

    <div class="bill-layout group-workspace">
        <section class="bill-card" aria-labelledby="group-members-heading">
            <h2 id="group-members-heading">Członkowie grupy</h2>
            <ul class="group-members">
                <?php foreach (array_keys($members) as $id): ?>
                    <li>
                        <?= htmlspecialchars($memberLabel($id)) ?>
                        <?php if ($group->isOwnedBy($id)): ?><small>– właściciel</small><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($group->isOwnedBy($userId)): ?>
                <form class="bill-form" action="<?= $groupPath ?>/members" method="post">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                    <label for="member-email">E-mail istniejącego konta SplitBill</label>
                    <input id="member-email" name="email" type="email" maxlength="255" required>
                    <button type="submit">Dodaj członka</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="bill-card" id="add-expense" aria-labelledby="add-expense-heading">
            <h2 id="add-expense-heading">Dodaj wydatek</h2>
            <form class="bill-form" action="<?= $groupPath ?>/expenses" method="post">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <label for="expense-name">Nazwa</label>
                <input id="expense-name" name="expense_name" maxlength="150"
                       value="<?= htmlspecialchars($expenseForm['name'] ?? '') ?>" required>
                <label for="expense-amount">Kwota</label>
                <input id="expense-amount" name="amount" inputmode="decimal" maxlength="13"
                       value="<?= htmlspecialchars($expenseForm['amount'] ?? '') ?>" placeholder="np. 120,50" required>
                <label for="expense-currency">Waluta</label>
                <select id="expense-currency" name="currency">
                    <?php foreach (Currency::cases() as $currency): ?>
                        <option value="<?= $currency->value ?>"<?= ($expenseForm['currency'] ?? 'PLN') === $currency->value ? ' selected' : '' ?>>
                            <?= $currency->value ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="expense-payer">Kto zapłacił?</label>
                <select id="expense-payer" name="payer_id" required>
                    <?php foreach (array_keys($members) as $id): ?>
                        <option value="<?= $id ?>"<?= ($expenseForm['payer'] ?? $userId) === $id ? ' selected' : '' ?>>
                            <?= htmlspecialchars($memberLabel($id)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <fieldset class="expense-participants">
                    <legend>Podziel po równo między</legend>
                    <?php foreach (array_keys($members) as $id): ?>
                        <label>
                            <input name="participants[]" type="checkbox" value="<?= $id ?>"
                                <?= in_array($id, $expenseForm['participants'] ?? array_keys($members), true) ? ' checked' : '' ?>>
                            <?= htmlspecialchars($memberLabel($id)) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
                <button type="submit">Zapisz wydatek</button>
            </form>
        </section>
    </div>

    <section id="group-expenses" aria-labelledby="group-expenses-heading">
        <h2 id="group-expenses-heading">Wydatki grupy</h2>
        <?php if ($expenses === []): ?>
            <p>Nie ma jeszcze wydatków w tej grupie.</p>
        <?php else: ?>
            <ul class="bill-history">
                <?php foreach ($expenses as $expense): ?>
                    <?php $expenseDate = $expense->createdAt->setTimezone($timezone); ?>
                    <li class="bill-card group-card">
                        <h3><?= htmlspecialchars($expense->name) ?> · <?= $expense->formatAmount($expense->totalCents) ?></h3>
                        <p>Płatnik: <?= htmlspecialchars($memberLabel($expense->payerId)) ?> ·
                            <time datetime="<?= $expenseDate->format(DATE_ATOM) ?>"><?= $expenseDate->format('d.m.Y') ?></time></p>
                        <ul class="group-members">
                            <?php foreach ($expense->shares as $id => $share): ?>
                                <?php if ($id === $expense->payerId || $share === 0): ?>
                                    <li><?= htmlspecialchars($memberLabel($id)) ?> — udział <?= $expense->formatAmount($share) ?></li>
                                <?php else: ?>
                                    <li><?= htmlspecialchars($memberLabel($id)) ?> → <?= htmlspecialchars($memberLabel($expense->payerId)) ?>:
                                        <?= $expense->formatAmount($share) ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
