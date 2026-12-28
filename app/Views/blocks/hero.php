<?php
$dark        = (bool) $block->field('dark', false);
$heading     = (string) $block->field('heading', '');
$lead        = $block->field('lead');
$buttonLabel = $block->field('button_label');
$buttonUrl   = $block->field('button_url');
?>
<section class="p-4 p-md-5 mb-4 rounded-3 <?= $dark ? 'bg-dark text-white' : 'bg-body-tertiary' ?>">
    <div class="py-3">
        <h2 class="display-6 fw-semibold"><?= esc($heading) ?></h2>
        <?php if ($lead !== null && $lead !== '') : ?>
            <p class="lead mb-4"><?= esc($lead) ?></p>
        <?php endif ?>
        <?php if ($buttonLabel !== null && $buttonLabel !== '' && $buttonUrl !== null && $buttonUrl !== '') : ?>
            <x-button-link href="<?= esc($buttonUrl, 'attr') ?>" color="<?= $dark ? 'light' : 'primary' ?>"><?= esc($buttonLabel) ?></x-button-link>
        <?php endif ?>
    </div>
</section>
