<?php
/**
 * Reusable annotated code panel.
 * Vars: $title (string), $path (string), $code (string).
 */
$title = $title ?? 'code';
$path  = $path  ?? '';
$code  = $code  ?? '';
?>
<article class="td-code-card td-glass">
    <header class="td-code-head">
        <div class="td-code-tabs">
            <span class="td-code-dot td-code-dot--red"></span>
            <span class="td-code-dot td-code-dot--yellow"></span>
            <span class="td-code-dot td-code-dot--green"></span>
            <span class="td-code-tab"><i class="bi bi-file-earmark-code"></i> <?= esc($path ?: $title) ?></span>
        </div>
        <button type="button" class="td-copy" data-copy-target>
            <i class="bi bi-clipboard"></i> Copy
        </button>
    </header>
    <pre><code class="language-php" data-code><?= esc($code) ?></code></pre>
</article>
