<?php
$heading  = $block->field('heading');
$columns  = max(2, min(4, (int) $block->field('columns', 3)));
$items    = (array) $block->field('items', []);
$colClass = match ($columns) {
    2       => 'col-md-6',
    3       => 'col-md-6 col-lg-4',
    default => 'col-md-6 col-lg-3',
};
?>
<section class="mb-4">
    <?php if ($heading !== null && $heading !== '') : ?>
        <h2 class="h3"><?= esc($heading) ?></h2>
    <?php endif ?>
    <div class="row g-3">
        <?php foreach ($items as $item) : ?>
            <div class="<?= $colClass ?>">
                <div class="card h-100">
                    <div class="card-body">
                        <?php if (! empty($item['icon'])) : ?>
                            <i class="fa <?= esc((string) $item['icon'], 'attr') ?> fa-lg text-primary mb-2"></i>
                        <?php endif ?>
                        <h3 class="h6 card-title"><?= esc((string) ($item['title'] ?? '')) ?></h3>
                        <?php if (! empty($item['text'])) : ?>
                            <p class="card-text small mb-0"><?= esc((string) $item['text']) ?></p>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>
