<?php
$timezone = new DateTimeZone('Europe/Warsaw');
$metrics = [
    'toPayCents' => ['Do zapłaty', 'pay', '↗'],
    'toReceiveCents' => ['Do otrzymania', 'receive', '↙'],
    'netCents' => ['Bilans ogólny', 'net', '↔'],
];
$formatAmount = static function (int $cents, string $currency): string {
    return ($cents < 0 ? '−' : '')
        . number_format(abs(intdiv($cents, 100)), 0, ',', ' ')
        . sprintf(',%02d %s', abs($cents % 100), $currency);
};
?>
<main class="dashboard overview">
    <header class="dashboard__heading overview__header">
        <h1>Pulpit</h1>
        <a class="overview__action" href="<?= htmlspecialchars($addExpensePath) ?>">
            <?= $groups === [] ? 'Utwórz grupę' : 'Dodaj wydatek' ?>
        </a>
    </header>

    <section class="overview__balances" aria-label="Podsumowanie wydatków grupowych">
        <?php foreach ($metrics as $key => [$label, $kind, $symbol]): ?>
            <section class="bill-card overview__balance overview__balance--<?= $kind ?>">
                <div class="overview__balance-heading">
                    <h2><?= $label ?></h2>
                    <span aria-hidden="true"><?= $symbol ?></span>
                </div>
                <?php if ($balances === []): ?>
                    <p class="overview__amount">0,00 PLN</p>
                <?php else: ?>
                    <?php foreach ($balances as $currency => $balance): ?>
                        <p class="overview__amount"><?= $key === 'netCents' && $balance[$key] > 0 ? '+' : '' ?><?= htmlspecialchars($formatAmount($balance[$key], $currency)) ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </section>

    <div class="overview__details">
        <section class="bill-card" aria-labelledby="recent-expenses-heading">
            <h2 id="recent-expenses-heading">Ostatnie wydatki</h2>
            <?php if ($recentExpenses === []): ?>
                <p>W Twoich grupach nie ma jeszcze wydatków.</p>
            <?php else: ?>
                <ul class="overview__list">
                    <?php foreach ($recentExpenses as $expense): ?>
                        <?php $createdAt = $expense['createdAt']->setTimezone($timezone); ?>
                        <li>
                            <span>
                                <strong><?= htmlspecialchars($expense['name']) ?></strong>
                                <span class="overview__expense-meta">
                                    <a href="/groups/<?= $expense['groupId'] ?>#group-expenses-heading"><?= htmlspecialchars($expense['groupName']) ?></a>
                                    <time datetime="<?= $createdAt->format(DATE_ATOM) ?>"><?= $createdAt->format('d.m.Y') ?></time>
                                </span>
                            </span>
                            <strong><?= htmlspecialchars($formatAmount($expense['totalCents'], $expense['currency'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="bill-card" aria-labelledby="overview-groups-heading">
            <h2 id="overview-groups-heading">Moje grupy</h2>
            <?php if ($groups === []): ?>
                <p>Nie masz jeszcze grup.</p>
            <?php else: ?>
                <ul class="overview__list">
                    <?php foreach ($groups as $group): ?>
                        <li><a href="/groups/<?= $group->getId() ?>"><?= htmlspecialchars($group->getName()) ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <p><a href="/groups">Zobacz wszystkie grupy</a></p>
            <?php endif; ?>
        </section>
    </div>
</main>
