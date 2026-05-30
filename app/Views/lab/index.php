<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>Four guided modules — each pairs the production code with the test that locks down its behaviour.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-lab-grid">

    <a href="<?= route_to('lab.unit') ?>" class="td-card td-lab-card">
        <div class="td-lab-icon td-lab-icon--cyan"><i class="bi bi-cpu"></i></div>
        <h3>Unit testing</h3>
        <p>Pure functions in <code>app/Helpers/math_helper.php</code>, verified by <code>MathHelperTest</code>.</p>
        <span class="td-link">Open module <i class="bi bi-arrow-right"></i></span>
    </a>

    <a href="<?= route_to('lab.feature') ?>" class="td-card td-lab-card">
        <div class="td-lab-icon td-lab-icon--violet"><i class="bi bi-router"></i></div>
        <h3>Feature testing</h3>
        <p><code>HomeTest</code> + <code>RoutesTest</code> — request the app's URLs through the framework and assert on the response.</p>
        <span class="td-link">Open module <i class="bi bi-arrow-right"></i></span>
    </a>

    <a href="<?= route_to('lab.http') ?>" class="td-card td-lab-card">
        <div class="td-lab-icon td-lab-icon--green"><i class="bi bi-arrow-down-up"></i></div>
        <h3>HTTP response testing</h3>
        <p>Form submission, status codes, header checks. See <code>FormSubmissionTest</code> + <code>JsonResponseTest</code>.</p>
        <span class="td-link">Open module <i class="bi bi-arrow-right"></i></span>
    </a>

    <a href="<?= route_to('lab.database') ?>" class="td-card td-lab-card">
        <div class="td-lab-icon td-lab-icon--orange"><i class="bi bi-database-fill"></i></div>
        <h3>Database testing</h3>
        <p><code>PostModelTest</code> using <code>DatabaseTestTrait</code> — auto-migrated, isolated SQLite per test.</p>
        <span class="td-link">Open module <i class="bi bi-arrow-right"></i></span>
    </a>

</section>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-mortarboard"></i> Vocabulary cheatsheet</header>

    <div class="td-vocab-grid">
        <div class="td-vocab">
            <h4>Unit test</h4>
            <p>One function in isolation. No DB. No HTTP. <strong>Fast.</strong></p>
        </div>
        <div class="td-vocab">
            <h4>Feature test</h4>
            <p>A whole route through the framework. Verifies what the user actually sees.</p>
        </div>
        <div class="td-vocab">
            <h4>Assertion</h4>
            <p>A single yes/no check — <code>assertStatus(200)</code>, <code>assertSame($a, $b)</code>.</p>
        </div>
        <div class="td-vocab">
            <h4>System Under Test</h4>
            <p>The function/class/route the test is verifying. Abbreviated SUT.</p>
        </div>
        <div class="td-vocab">
            <h4>Fixture</h4>
            <p>The data a test sets up before it runs. In DB tests, the migrated tables + seeded rows.</p>
        </div>
        <div class="td-vocab">
            <h4>Green / red bar</h4>
            <p>PHPUnit prints a green dot per passing test, a red <code>F</code> per failure.</p>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
