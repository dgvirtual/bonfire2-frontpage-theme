<?php
$heading = $block->field('heading');
$text    = (string) $block->field('text', '');
?>
<section class="mb-4">
    <?php if ($heading !== null && $heading !== '') : ?>
        <h2 class="h3"><?= esc($heading) ?></h2>
    <?php endif ?>
    <div class="block-markdown"><?= content_markdown($text) ?></div>
</section>
