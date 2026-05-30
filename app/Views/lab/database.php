<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>Test a model against a fresh, isolated database — every test, every time.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-info-circle"></i> How <code>DatabaseTestTrait</code> works</header>
    <ol class="td-step-list">
        <li>Reads the <strong>tests</strong> connection group from <code>.env</code> (we point it at SQLite <code>:memory:</code>).</li>
        <li>Runs every migration in the namespace listed in <code>$namespace</code> (here: <code>App</code>) before the first test.</li>
        <li>With <code>$refresh = true</code> it <em>truncates</em> between tests so each method starts clean.</li>
        <li>Provides extra assertions like <code>$this-&gt;seeInDatabase('posts', [...])</code>.</li>
    </ol>
</section>

<?= $this->include('partials/codeblock', ['title' => 'PostModel.php', 'path' => $modelPath, 'code' => $modelCode]) ?>

<?= $this->include('partials/codeblock', ['title' => 'PostModelTest.php', 'path' => $testPath, 'code' => $testCode]) ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-exclamation-triangle"></i> The cardinal rule</header>
    <p>
        Production data is <strong>not</strong> a test fixture. Always point database tests at a separate
        connection (the <code>tests</code> group in <code>.env</code>) — preferably an in-memory SQLite — so a
        rogue insert can never leak into <code>testdrive_lab</code> (or worse, prod).
    </p>
</section>

<?= $this->endSection() ?>
