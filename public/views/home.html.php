<main class="home">
    <header class="home__intro">
        <h1><?= htmlspecialchars($heading) ?></h1>
        <p>Sprawdź, ile przypada na osobę, i wracaj do zapisanych rozliczeń.</p>
    </header>

    <div class="home__features">
        <a class="home-feature home-feature--split" href="/dashboard" aria-labelledby="home-split-title">
            <div class="home-feature__preview" aria-hidden="true">
                <div class="home-receipt">
                    <div class="home-receipt__line">
                        <span>Pizza dla 4 osób</span>
                        <strong>120,00 zł</strong>
                    </div>
                    <div class="home-receipt__total">
                        <span>Na osobę</span>
                        <strong>30,00 zł</strong>
                    </div>
                </div>
            </div>
            <div class="home-feature__content">
                <div>
                    <h2 id="home-split-title">Podziel rachunek</h2>
                    <p>Wpisz kwotę i liczbę osób, aby obliczyć równy podział.</p>
                </div>
                <span class="home-feature__arrow" aria-hidden="true">↗</span>
            </div>
        </a>

        <a class="home-feature home-feature--history" href="/bills/history" aria-labelledby="home-history-title">
            <div class="home-feature__preview" aria-hidden="true">
                <div class="home-history-preview">
                    <div class="home-history-preview__row">
                        <span><strong>Kolacja</strong><small>3 osoby</small></span>
                        <strong>150,00 zł</strong>
                    </div>
                    <div class="home-history-preview__row">
                        <span><strong>Kino</strong><small>2 osoby</small></span>
                        <strong>64,00 zł</strong>
                    </div>
                </div>
            </div>
            <div class="home-feature__content">
                <div>
                    <h2 id="home-history-title">Historia rachunków</h2>
                    <p>Po zalogowaniu znajdziesz tu rachunki zapisane na swoim koncie.</p>
                </div>
                <span class="home-feature__arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    </div>
</main>
