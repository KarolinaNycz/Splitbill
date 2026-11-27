<?php /** @var list<\App\Model\Bill> $bills */ ?>
<main class="dashboard">
    <header class="dashboard__heading">
        <h1>Historia rachunków</h1>
    </header>

    <?php if (!$signedIn): ?>
        <p><a href="/login">Zaloguj się</a>, aby zobaczyć zapisane rachunki.</p>
    <?php elseif ($bills === []): ?>
        <p>Nie masz jeszcze zapisanych rachunków. <a href="/dashboard">Podziel rachunek</a> i zapisz wynik.</p>
    <?php else: ?>
        <?php if ($saved): ?>
            <p class="form-message form-message--success" role="status">Rachunek zapisany w historii.</p>
        <?php endif; ?>
        <ul class="bill-history">
            <?php foreach ($bills as $bill): ?>
                <?php $createdAt = $bill->getCreatedAt()->setTimezone(new DateTimeZone('Europe/Warsaw')); ?>
                <li class="bill-card">
                    <h2><?= htmlspecialchars($bill->getName()) ?></h2>
                    <dl>
                        <dt>Zapisano</dt>
                        <dd><time datetime="<?= $createdAt->format(DATE_ATOM) ?>"><?= $createdAt->format('d.m.Y H:i') ?></time></dd>
                        <dt>Kwota rachunku</dt>
                        <dd><?= number_format((float) $bill->getTotalAmount(), 2, ',', ' ') ?> <?= $bill->getCurrency()->displayUnit() ?></dd>
                        <dt>Liczba osób</dt>
                        <dd><?= $bill->getPeopleCount() ?></dd>
                        <dt>Kwota na osobę</dt>
                        <dd><?= number_format((float) $bill->getAmountPerPerson(), 2, ',', ' ') ?> <?= $bill->getCurrency()->displayUnit() ?></dd>
                    </dl>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
