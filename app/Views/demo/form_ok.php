<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="td-card">
    <h1 style="margin-top: 0;"><i class="bi bi-check-circle-fill td-accent-green"></i> Submission accepted</h1>
    <p>Hello, <strong><?= esc($name) ?></strong> &lt;<code><?= esc($email) ?></code>&gt; — the controller validated your data and would normally hand off to a model from here.</p>
    <a class="td-btn td-btn-ghost" href="<?= route_to('demo.form') ?>"><i class="bi bi-arrow-left"></i> Back to form</a>
</section>

<?= $this->endSection() ?>
