<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>Drive the framework end-to-end without a web server. This is where Activity TASK 01–04 lives.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-1-circle-fill td-accent-violet"></i> TASK 01–03 · The canonical test</header>
    <p>
        <code>tests/feature/HomeTest.php</code> is the activity's
        target file. The <code>FeatureTestTrait</code> exposes
        <code>$this-&gt;get()</code> which runs a synthetic HTTP request
        through CodeIgniter's router exactly as a browser would —
        no Apache, no Nginx, no waiting.
    </p>
</section>

<?= $this->include('partials/codeblock', ['title' => 'HomeTest.php', 'path' => $testPath, 'code' => $testCode]) ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-info-circle"></i> What <code>assertStatus(200)</code> means</header>
    <p>
        Every HTTP response carries a numeric status code. <strong>200 OK</strong> means "we received and
        successfully processed your request." Common neighbours:
    </p>
    <table class="td-table">
        <thead><tr><th>Code</th><th>Meaning</th><th>When you'd see it</th></tr></thead>
        <tbody>
            <tr><td><strong>200</strong></td><td>OK</td><td>Page rendered successfully.</td></tr>
            <tr><td>302</td><td>Found (redirect)</td><td>Form validation fail → redirect back.</td></tr>
            <tr><td>303</td><td>See Other</td><td>PRG pattern after a successful POST.</td></tr>
            <tr><td>403</td><td>Forbidden</td><td>CSRF token missing or invalid.</td></tr>
            <tr><td>404</td><td>Not Found</td><td>Route doesn't exist.</td></tr>
            <tr><td>500</td><td>Internal Server Error</td><td>Uncaught exception in your code.</td></tr>
        </tbody>
    </table>
    <p>
        <code>assertStatus(200)</code> says "the response code MUST equal 200." If the page returns 500,
        PHPUnit prints a red <code>F</code> with the failing file and line, and you go fix the bug.
    </p>
</section>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-2-circle-fill td-accent-violet"></i> Route sweep — data providers</header>
    <p>
        <code>RoutesTest</code> uses PHPUnit's <code>@dataProvider</code> to sweep every named page in the
        app with one test method. Add a row to the provider → instant coverage for a new route.
    </p>
</section>

<?= $this->include('partials/codeblock', ['title' => 'RoutesTest.php', 'path' => $routesPath, 'code' => $routesCode]) ?>

<?= $this->endSection() ?>
