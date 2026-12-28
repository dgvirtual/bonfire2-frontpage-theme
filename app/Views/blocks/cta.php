<?php
$heading = (string) $block->field('heading', '');
$text    = $block->field('text');
$label   = $block->field('label');
$url     = $block->field('url');
$style   = (string) $block->field('style', 'primary');

if (! in_array($style, ['primary', 'success', 'dark'], true)) {
    $style = 'primary';
}
?>
<section class="p-4 mb-4 rounded-3 border bg-body-tertiary">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h4 mb-1"><?= esc($heading) ?></h2>
            <?php if ($text !== null && $text !== '') : ?>
                <p class="mb-0"><?= esc($text) ?></p>
            <?php endif ?>
        </div>
        <?php if ($label !== null && $label !== '' && $url !== null && $url !== '') : ?>
            <x-button-link href="<?= esc($url, 'attr') ?>" color="<?= esc($style, 'attr') ?>"><?= esc($label) ?></x-button-link>
        <?php endif ?>
    </div>
</section>
