<?php
$nav = [
    ['key' => 'dashboard', 'label' => 'Command Center', 'icon' => 'bi-grid-1x2-fill',         'route' => 'dashboard'],
    ['key' => 'lab',       'label' => 'Testing Lab',    'icon' => 'bi-beaker',                'route' => 'lab.index'],
    ['key' => 'runner',    'label' => 'Live Runner',    'icon' => 'bi-play-circle-fill',      'route' => 'runner.index'],
    ['key' => 'debug',     'label' => 'Debugging',      'icon' => 'bi-bug-fill',              'route' => 'debug.index'],
];
?>
<aside class="td-sidebar td-glass" aria-label="Primary navigation">
    <a class="td-brand" href="<?= route_to('dashboard') ?>">
        <span class="td-brand-mark"><i class="bi bi-cpu-fill"></i></span>
        <span class="td-brand-text">
            <span class="td-brand-top">TEST DRIVE</span>
            <span class="td-brand-bot">// phpunit lab</span>
        </span>
    </a>

    <nav class="td-nav" role="navigation">
        <?php foreach ($nav as $item): ?>
            <a class="td-nav-item <?= ($activeNav ?? '') === $item['key'] ? 'td-nav-item--active' : '' ?>"
               href="<?= route_to($item['route']) ?>">
                <i class="bi <?= esc($item['icon']) ?>"></i>
                <span><?= esc($item['label']) ?></span>
            </a>
        <?php endforeach; ?>

        <div class="td-nav-section">// lab modules</div>
        <a class="td-nav-sub" href="<?= route_to('lab.unit') ?>"><i class="bi bi-dash"></i> Unit tests</a>
        <a class="td-nav-sub" href="<?= route_to('lab.feature') ?>"><i class="bi bi-dash"></i> Feature tests</a>
        <a class="td-nav-sub" href="<?= route_to('lab.http') ?>"><i class="bi bi-dash"></i> HTTP tests</a>
        <a class="td-nav-sub" href="<?= route_to('lab.database') ?>"><i class="bi bi-dash"></i> Database tests</a>
    </nav>

    <div class="td-sidebar-meta">
        <div class="td-meta-row"><span>tests dir</span><code>tests/</code></div>
        <div class="td-meta-row"><span>runner</span><code>vendor/bin/phpunit</code></div>
    </div>
</aside>
