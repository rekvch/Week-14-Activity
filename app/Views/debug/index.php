<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>Stack traces, dd(), dump(), and the debug toolbar — your toolbox for "why is this red?"<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="td-info-grid">
    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-bullseye td-accent-cyan"></i> <code>dd($value)</code></header>
        <p>
            "Dump and die." Pretty-prints any value and stops execution dead. Use it when you want to
            stare at the variable, not when you want to keep running.
        </p>
        <pre class="td-mini"><code class="language-php">// in any controller / model
public function index()
{
    $user = $this-&gt;userModel-&gt;find(42);
    dd($user); // halts here, prints the array
}</code></pre>
    </article>

    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-printer td-accent-violet"></i> <code>dump($value)</code></header>
        <p>
            Same pretty-printer, but the request <em>continues</em>. Useful in loops, or when you want to
            see several values laid out before the final response.
        </p>
        <pre class="td-mini"><code class="language-php">foreach ($rows as $row) {
    dump($row['id']);
}
return $this-&gt;response-&gt;setBody('done');</code></pre>
    </article>

    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-tools td-accent-orange"></i> Debug toolbar</header>
        <p>
            When <code>CI_ENVIRONMENT=development</code>, every page gets a floating toolbar in the
            bottom-right with timing, queries, the view chain, and the request object.
            One click → "Open in Editor" jumps your IDE to the right line.
        </p>
    </article>

    <article class="td-card">
        <header class="td-card-h"><i class="bi bi-stack td-accent-green"></i> Read the stack <em>top-down</em></header>
        <p>
            PHP stack traces show the most recent call first (<code>#0</code>) and walk back. Your bug is
            almost always at <code>#0</code> or <code>#1</code>; everything below is framework plumbing.
            Read until you see <strong>your</strong> file path, then jump there.
        </p>
    </article>
</section>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-diagram-3"></i> The debugging workflow</header>
    <ol class="td-step-list">
        <li><strong>Reproduce.</strong> Find the exact request or test that fails. Make sure it fails reliably.</li>
        <li><strong>Read the error.</strong> Exception class + message + file + line — usually 90% of the answer.</li>
        <li><strong>Read the stack.</strong> Frame <code>#0</code> first. Keep walking until you hit your own code.</li>
        <li><strong>Bisect.</strong> Add <code>dump()</code> calls upstream of the failing line until the bad value appears.</li>
        <li><strong>Fix &amp; lock in.</strong> Add a regression test (especially feature tests for routes), then ship.</li>
    </ol>
</section>

<section class="td-card">
    <header class="td-card-h"><i class="bi bi-shield-exclamation"></i> Common PHPUnit error messages</header>
    <table class="td-table">
        <thead><tr><th>Message</th><th>What it means</th><th>What to do</th></tr></thead>
        <tbody>
            <tr>
                <td><code>Failed asserting that 500 matches expected 200.</code></td>
                <td>Your assertion expected <code>200</code> but the route threw.</td>
                <td>Open the CI4 log under <code>writable/logs/</code>; read frame <code>#0</code>.</td>
            </tr>
            <tr>
                <td><code>Failed asserting that '&lt;...&gt;' contains 'expected'.</code></td>
                <td><code>assertSee()</code> couldn't find the text.</td>
                <td>Check whether the view changed wording, or whether you pluralised in code.</td>
            </tr>
            <tr>
                <td><code>SQLSTATE[HY000]: no such table: db_posts</code></td>
                <td>Database test ran without migrations.</td>
                <td>Set <code>protected $namespace = 'App'</code> on the test class.</td>
            </tr>
            <tr>
                <td><code>1 error, 0 failures.</code></td>
                <td>A test method threw an uncaught exception.</td>
                <td>"Errors" are unexpected throws; "failures" are failed assertions. Both red.</td>
            </tr>
        </tbody>
    </table>
</section>

<?= $this->endSection() ?>
