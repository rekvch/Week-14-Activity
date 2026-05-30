<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>An interactive lab for learning automated testing in CodeIgniter 4.<?= $this->endSection() ?>

<?= $this->section('actions') ?>
    <a href="<?= route_to('runner.index') ?>" class="td-btn td-btn-primary"><i class="bi bi-play-fill"></i> Run the suite</a>
    <a href="<?= route_to('lab.index') ?>" class="td-btn td-btn-ghost"><i class="bi bi-beaker"></i> Open the lab</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-hero td-glass">
    <div class="td-hero-text">
        <span class="td-eyebrow">// welcome.operator</span>
        <h2 class="td-hero-title">Write tests. <span class="td-accent-green">Trust</span> your code.</h2>
        <p class="td-hero-sub">
            The Test Drive is a self-contained CI4 application that demonstrates the four practical flavours of
            automated testing — <strong>unit</strong>, <strong>feature</strong>, <strong>HTTP-response</strong>,
            and <strong>database</strong> — and lets you run the suite live from your browser.
        </p>
    </div>
    <div class="td-hero-glyph" aria-hidden="true">
        <div class="td-hero-ring td-hero-ring--1"></div>
        <div class="td-hero-ring td-hero-ring--2"></div>
        <i class="bi bi-bezier2"></i>
    </div>
</section>

<section class="td-stat-grid">
    <article class="td-card">
        <div class="td-stat-icon td-stat-icon--green"><i class="bi bi-check2-square"></i></div>
        <div class="td-stat-label">Total test files</div>
        <div class="td-stat-value" data-count-to="<?= esc((string) $testCounts['_total']) ?>">0</div>
        <div class="td-stat-meta">Scanned from <code>tests/</code></div>
    </article>
    <article class="td-card">
        <div class="td-stat-icon td-stat-icon--cyan"><i class="bi bi-cpu"></i></div>
        <div class="td-stat-label">Unit</div>
        <div class="td-stat-value" data-count-to="<?= esc((string) $testCounts['unit']) ?>">0</div>
        <div class="td-stat-meta">Pure functions, no I/O</div>
    </article>
    <article class="td-card">
        <div class="td-stat-icon td-stat-icon--violet"><i class="bi bi-globe2"></i></div>
        <div class="td-stat-label">Feature / HTTP</div>
        <div class="td-stat-value" data-count-to="<?= esc((string) $testCounts['feature']) ?>">0</div>
        <div class="td-stat-meta">Routes, responses, forms</div>
    </article>
    <article class="td-card">
        <div class="td-stat-icon td-stat-icon--orange"><i class="bi bi-database-fill"></i></div>
        <div class="td-stat-label">Database</div>
        <div class="td-stat-value" data-count-to="<?= esc((string) $testCounts['database']) ?>">0</div>
        <div class="td-stat-meta">Auto-migrated SQLite</div>
    </article>
</section>

<section class="td-info-grid">
    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-1-circle-fill td-accent-cyan"></i> What testing is</header>
        <p>
            Code that runs other code, automatically, and tells you whether the result matches what you expect.
            Each test is a small program that says "given input X, the system MUST produce output Y" — a written
            promise the framework keeps for you.
        </p>
    </article>
    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-2-circle-fill td-accent-violet"></i> Why it matters</header>
        <p>
            A test suite is a regression net. The first time you ship a bug you can't reproduce, you'll wish
            you had one. Once it exists, every refactor becomes safe — green bar → ship; red bar → don't.
            Tests are the only honest measure of "done."
        </p>
    </article>
    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-3-circle-fill td-accent-green"></i> What PHPUnit is</header>
        <p>
            The de-facto PHP testing framework. CI4 ships with it pre-wired: tests live in <code>tests/</code>,
            you run them with <code>vendor/bin/phpunit</code>, and your test classes extend
            <code>CIUnitTestCase</code> to get framework helpers like <code>$this-&gt;get('/')</code>.
        </p>
    </article>
</section>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-list-check"></i> The four-step workflow this app teaches</header>
    <ol class="td-step-list">
        <li>
            <strong>TASK 01 — open the test file.</strong>
            Tests live under <code>tests/</code>; mirror your app structure (controllers under
            <code>tests/feature/</code>, helpers/models under <code>tests/unit/</code>).
            See <a href="<?= route_to('lab.feature') ?>">Feature testing</a>.
        </li>
        <li>
            <strong>TASK 02 — create a test method.</strong>
            Public method, name starts with <code>test</code>, returns <code>void</code>. PHPUnit auto-discovers it.
        </li>
        <li>
            <strong>TASK 03 — add an assertion.</strong>
            <code>$result = $this-&gt;get('/');</code> &nbsp;<code>$result-&gt;assertStatus(200);</code> —
            the contract: "the homepage MUST return HTTP 200."
        </li>
        <li>
            <strong>TASK 04 — run the suite.</strong>
            <code>./vendor/bin/phpunit</code> in your terminal, or hit
            <a href="<?= route_to('runner.index') ?>">Live Runner</a> in the sidebar.
        </li>
    </ol>
</section>

<?= $this->endSection() ?>
