<?= $this->extend('layouts/main') ?>

<?= $this->section('subtitle') ?>The form FormSubmissionTest exercises.<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?: []; ?>

<section class="td-card" style="max-width: 520px;">
    <form method="post" action="<?= route_to('demo.submit') ?>" class="td-form">
        <?= csrf_field() ?>

        <div class="td-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="100"
                   value="<?= esc(old('name', '')) ?>"
                   class="td-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                   placeholder="e.g. Alice Tester">
            <?php if (isset($errors['name'])): ?>
                <div class="td-field-error"><?= esc($errors['name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="td-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150"
                   value="<?= esc(old('email', '')) ?>"
                   class="td-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   placeholder="alice@example.com">
            <?php if (isset($errors['email'])): ?>
                <div class="td-field-error"><?= esc($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="td-btn td-btn-primary">
            <i class="bi bi-send-fill"></i> Submit
        </button>
    </form>
</section>

<?= $this->endSection() ?>
