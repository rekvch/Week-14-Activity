<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>Run the full PHPUnit suite from your browser. The button below shells out to <code>vendor/bin/phpunit</code> and pipes the output back here.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-play-circle"></i> Run the suite</header>
    <p>
        Equivalent to running <code>./vendor/bin/phpunit</code> in a terminal at the project root.
        The runner spawns a child PHP process, captures stdout + stderr, and parses the summary line
        to produce the badge counts on the right.
    </p>
    <div class="td-runner-actions">
        <button type="button" class="td-btn td-btn-primary" id="td-run">
            <i class="bi bi-play-fill"></i> Run tests
        </button>
        <span class="td-runner-state" id="td-state">idle</span>
    </div>
</section>

<section class="td-runner-grid">

    <article class="td-card td-stat" id="td-card-tests">
        <div class="td-stat-icon td-stat-icon--violet"><i class="bi bi-check2-square"></i></div>
        <div class="td-stat-label">Tests</div>
        <div class="td-stat-value" id="td-stat-tests">—</div>
        <div class="td-stat-meta">total methods</div>
    </article>
    <article class="td-card td-stat" id="td-card-assertions">
        <div class="td-stat-icon td-stat-icon--cyan"><i class="bi bi-asterisk"></i></div>
        <div class="td-stat-label">Assertions</div>
        <div class="td-stat-value" id="td-stat-assertions">—</div>
        <div class="td-stat-meta">checks executed</div>
    </article>
    <article class="td-card td-stat" id="td-card-fail">
        <div class="td-stat-icon td-stat-icon--red"><i class="bi bi-x-octagon-fill"></i></div>
        <div class="td-stat-label">Failures + errors</div>
        <div class="td-stat-value" id="td-stat-fail">—</div>
        <div class="td-stat-meta">red bar count</div>
    </article>
    <article class="td-card td-stat" id="td-card-time">
        <div class="td-stat-icon td-stat-icon--green"><i class="bi bi-clock"></i></div>
        <div class="td-stat-label">Duration</div>
        <div class="td-stat-value" id="td-stat-time">—</div>
        <div class="td-stat-meta">seconds wall</div>
    </article>

</section>

<article class="td-code-card td-glass" id="td-terminal">
    <header class="td-code-head">
        <div class="td-code-tabs">
            <span class="td-code-dot td-code-dot--red"></span>
            <span class="td-code-dot td-code-dot--yellow"></span>
            <span class="td-code-dot td-code-dot--green"></span>
            <span class="td-code-tab"><i class="bi bi-terminal"></i> phpunit.stdout</span>
        </div>
        <span class="td-runner-result" id="td-result">awaiting run…</span>
    </header>
    <pre class="td-terminal-body" id="td-output"><span class="td-mono td-muted">$ vendor/bin/phpunit
# Click <strong>Run tests</strong> above to launch the suite.
</span></pre>
</article>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-info-circle"></i> Also available from the terminal</header>
    <pre class="td-mini"><code class="language-php">cd H:\Replit_mobile_dev\test-drive

# run everything
vendor\bin\phpunit

# run a single test class
vendor\bin\phpunit tests/feature/HomeTest.php

# run a single method, with verbose output
vendor\bin\phpunit --filter testHomePage --testdox</code></pre>
</section>

<?= $this->endSection() ?>
