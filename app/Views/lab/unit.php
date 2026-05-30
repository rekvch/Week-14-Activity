<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>One function, one test method. No framework state. The cheapest tests you'll write — and the ones you'll write most.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-1-circle-fill td-accent-cyan"></i> The system under test</header>
    <p>
        <code>app/Helpers/math_helper.php</code> exports four pure functions:
        <code>sum_numbers()</code>, <code>is_even()</code>, <code>factorial()</code>,
        <code>slugify()</code>. They take input, return output, raise on invalid input — and never touch the database, the session, or HTTP.
    </p>
</section>

<?= $this->include('partials/codeblock', ['title' => 'math_helper.php', 'path' => $sutPath, 'code' => $sutCode]) ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-2-circle-fill td-accent-cyan"></i> The test</header>
    <p>
        <code>tests/unit/MathHelperTest.php</code> verifies every branch. Watch how
        <code>setUp()</code> loads the helper (so we don't depend on autoload caching),
        and how <code>expectException()</code> handles the negative-input case.
    </p>
</section>

<?= $this->include('partials/codeblock', ['title' => 'MathHelperTest.php', 'path' => $testPath, 'code' => $testCode]) ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-lightbulb"></i> Why this is fast</header>
    <ul class="td-bullet-list">
        <li>No HTTP — we never touch <code>FeatureTestTrait</code>.</li>
        <li>No database — we never touch <code>DatabaseTestTrait</code>.</li>
        <li>No filesystem — pure in-memory computation.</li>
        <li>Each test method runs in single-digit milliseconds.</li>
    </ul>
</section>

<?= $this->endSection() ?>
