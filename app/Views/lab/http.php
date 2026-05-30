<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>Beyond 200 OK — header checks, JSON shape, redirect chains, form validation.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-list-ul"></i> The FeatureTestTrait assertions you'll use most</header>
    <table class="td-table">
        <thead><tr><th>Assertion</th><th>Checks</th></tr></thead>
        <tbody>
            <tr><td><code>assertStatus(int)</code></td><td>Numeric HTTP status code.</td></tr>
            <tr><td><code>assertOK()</code></td><td>2xx response.</td></tr>
            <tr><td><code>assertRedirect()</code></td><td>3xx response.</td></tr>
            <tr><td><code>assertRedirectTo(string)</code></td><td>Redirect target URL.</td></tr>
            <tr><td><code>assertSee(string, ?selector)</code></td><td>Text present in body (or inside a CSS selector).</td></tr>
            <tr><td><code>assertDontSee(string)</code></td><td>Text absent from body.</td></tr>
            <tr><td><code>assertHeader(string, ?value)</code></td><td>Response header present (optionally with value).</td></tr>
            <tr><td><code>assertJSONFragment(array)</code></td><td>JSON body contains the given fragment.</td></tr>
            <tr><td><code>assertSessionHas(key, ?value)</code></td><td>A session value was set.</td></tr>
        </tbody>
    </table>
</section>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-shield-lock"></i> Form submission test</header>
    <p>
        <code>FormSubmissionTest</code> drives <code>POST /demo/form</code> three ways:
        <strong>(1)</strong> GET renders the form with a CSRF hash present;
        <strong>(2)</strong> a valid POST renders the success view;
        <strong>(3)</strong> an invalid POST 302-redirects back with the validation errors flashed.
    </p>
</section>

<?= $this->include('partials/codeblock', ['title' => 'FormSubmissionTest.php', 'path' => $testPath, 'code' => $testCode]) ?>

<?= $this->endSection() ?>
