<main>
    <section aria-labelledby="projects-heading">
        <h1 id="projects-heading">Twoje projekty</h1>
        <?php foreach ($projects as $project): ?>
            <article>
                <h2><?= htmlspecialchars($project['name']) ?></h2>
                <p>Status: <?= htmlspecialchars($project['status']) ?></p>
                <a href="/projects/<?= $project['id'] ?>">Zobacz szczegóły</a>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<footer><p>ProjectFlow</p></footer>
