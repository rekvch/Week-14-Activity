<?php
$pageTitle = $pageTitle ?? 'The Test Drive';
$activeNav = $activeNav ?? 'dashboard';
$toast     = session()->getFlashdata('toast');
?>
<!doctype html>
<html lang="en" data-theme="vscode">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?> · The Test Drive</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/highlight.js@11.10.0/styles/atom-one-dark.min.css">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token-hash" content="<?= csrf_hash() ?>">
</head>
<body>

<div class="td-shell">

    <?= $this->include('partials/sidebar') ?>

    <main class="td-main">

        <header class="td-topbar td-glass">
            <div class="td-topbar-left">
                <span class="td-dot td-dot--ok"></span>
                <span class="td-mono td-muted">env</span><span class="td-mono"><?= esc(ENVIRONMENT) ?></span>
                <span class="td-divider"></span>
                <span class="td-mono td-muted">php</span><span class="td-mono"><?= esc(PHP_VERSION) ?></span>
                <span class="td-divider"></span>
                <span class="td-mono td-muted">phpunit</span><span class="td-mono">9.6</span>
            </div>
            <div class="td-topbar-right">
                <span class="td-mono td-clock" id="td-clock">--:--:--</span>
            </div>
        </header>

        <header class="td-page-head">
            <div>
                <span class="td-eyebrow">// <?= esc($activeNav) ?>.module</span>
                <h1 class="td-page-title"><?= esc($pageTitle) ?></h1>
                <?php if ($sub = trim((string) $this->renderSection('subtitle'))): ?>
                    <p class="td-page-sub"><?= $sub ?></p>
                <?php endif; ?>
            </div>
            <div class="td-page-actions">
                <?= $this->renderSection('actions') ?>
            </div>
        </header>

        <section class="td-content">
            <?= $this->renderSection('content') ?>
        </section>

        <footer class="td-footer">
            <span><i class="bi bi-terminal-fill"></i> The Test Drive &middot; CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> &middot; PHPUnit-driven</span>
            <span>&copy; <?= date('Y') ?></span>
        </footer>

    </main>

</div>

<div id="toast-stack" class="td-toast-stack" aria-live="polite" aria-atomic="true">
<?php if ($toast): ?>
    <div class="td-toast td-toast--<?= esc($toast['type'] ?? 'info') ?>" role="status">
        <i class="bi <?= ($toast['type'] ?? '') === 'success' ? 'bi-check-circle-fill' : (($toast['type'] ?? '') === 'error' ? 'bi-x-octagon-fill' : 'bi-info-circle-fill') ?>"></i>
        <span><?= esc($toast['text'] ?? '') ?></span>
    </div>
<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/highlight.js@11.10.0/lib/core.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/highlight.js@11.10.0/lib/languages/php.min.js"></script>
<script>hljs.registerLanguage('php', window.hljsDefineLanguage || hljs.getLanguage('php')); document.querySelectorAll('pre code').forEach(b => hljs.highlightElement(b));</script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
