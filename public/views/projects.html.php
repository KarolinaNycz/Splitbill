<?php

use App\Model\Project;

$statusLabels = [
    'planned' => 'Planowany',
    'active' => 'Aktywny',
    'completed' => 'Ukończony',
];
?>
<main class="dashboard projects-page">
    <header class="dashboard__heading">
        <h1>Projekty</h1>
        <p>Projekty są trwale przechowywane w PostgreSQL.</p>
    </header>

    <?php if (!empty($message)): ?>
        <p class="form-message form-message--success" role="status"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p class="form-message form-message--error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <section class="bill-card project-create" aria-labelledby="project-create-heading">
        <h2 id="project-create-heading">Dodaj projekt</h2>
        <form class="bill-form project-form" action="/projects" method="post">
            <label for="project-title">Tytuł</label>
            <input id="project-title" name="title" maxlength="150" required>

            <label for="project-description">Opis</label>
            <textarea id="project-description" name="description" rows="3"></textarea>

            <label for="project-status">Status</label>
            <select id="project-status" name="status">
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= htmlspecialchars($status) ?>"><?= htmlspecialchars($statusLabels[$status]) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Dodaj projekt</button>
        </form>
    </section>

    <section class="project-list" aria-labelledby="project-list-heading">
        <h2 id="project-list-heading">Lista projektów</h2>

        <?php if ($projects === []): ?>
            <p class="project-empty">Brak projektów. Dodaj pierwszy powyżej.</p>
        <?php endif; ?>

        <?php foreach ($projects as $project): ?>
            <?php /** @var Project $project */ ?>
            <article class="project-card">
                <form class="project-form" action="/projects/<?= $project->getId() ?>/update" method="post">
                    <label for="title-<?= $project->getId() ?>">Tytuł</label>
                    <input id="title-<?= $project->getId() ?>" name="title" maxlength="150" required
                           value="<?= htmlspecialchars($project->getTitle()) ?>">

                    <label for="description-<?= $project->getId() ?>">Opis</label>
                    <textarea id="description-<?= $project->getId() ?>" name="description" rows="3"><?= htmlspecialchars((string) $project->getDescription()) ?></textarea>

                    <label for="status-<?= $project->getId() ?>">Status</label>
                    <select id="status-<?= $project->getId() ?>" name="status">
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= htmlspecialchars($status) ?>"<?= $project->getStatus() === $status ? ' selected' : '' ?>>
                                <?= htmlspecialchars($statusLabels[$status]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <p class="project-card__date">
                        Utworzono: <?= htmlspecialchars($project->getCreatedAt()?->format('d.m.Y H:i') ?? '') ?>
                    </p>
                    <button type="submit">Zapisz zmiany</button>
                </form>
                <form action="/projects/<?= $project->getId() ?>/delete" method="post"
                      onsubmit="return confirm('Usunąć ten projekt?')">
                    <button class="button-danger" type="submit">Usuń</button>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
</main>
