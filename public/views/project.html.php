<main>
    <article>
        <h1><?= htmlspecialchars($projectName) ?></h1>
        <p>Numer projektu: <?= $projectId ?></p>
        <p>Status: W trakcie</p>
        <section aria-labelledby="tasks-heading">
            <h2 id="tasks-heading">Najbliższe zadania</h2>
            <ul>
                <li>Przygotować makiety</li>
                <li>Zbudować widoki HTML</li>
                <li>Sprawdzić routing</li>
            </ul>
        </section>
    </article>
</main>
