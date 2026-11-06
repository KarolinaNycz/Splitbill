<main class="dashboard">
    <header class="dashboard__heading">
        <h1>Dashboard</h1>
        <p>Podsumowanie projektów</p>
    </header>

    <section class="summary-grid" aria-label="Podsumowanie projektów">
        <article class="summary-card summary-card--active">
            <p class="summary-card__value"><?= $activeProjects ?></p>
            <h2>Aktywne projekty</h2>
        </article>
        <article class="summary-card summary-card--completed">
            <p class="summary-card__value"><?= $completedProjects ?></p>
            <h2>Zakończone projekty</h2>
        </article>
    </section>

    <section class="recent-projects" aria-labelledby="recent-projects-heading">
        <h2 id="recent-projects-heading">Ostatnie projekty</h2>
        <div class="project-grid">
            <?php foreach ($recentProjects as $project): ?>
                <article class="project-card">
                    <h3><?= htmlspecialchars($project['name']) ?></h3>
                    <p class="project-card__status project-card__status--<?= $project['statusClass'] ?>">
                        Status: <?= htmlspecialchars($project['status']) ?>
                    </p>
                    <a href="/projects/<?= $project['id'] ?>">Zobacz szczegóły</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
