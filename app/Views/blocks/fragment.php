<?php $fragment = $block->fragment(); ?>

<?php if ($fragment !== null) : ?>
    <aside class="card border-primary mb-4">
        <div class="card-header text-bg-primary">Fragment · <?= esc($fragment->title) ?></div>
        <div class="card-body">
            <?= $fragment->content() ?>
        </div>
        <div class="card-footer small text-body-secondary">
            Embedded by the built-in <code>fragment</code> block.
            <a href="<?= site_url('content/fragments') ?>">How fragments work</a>
        </div>
    </aside>
<?php endif ?>
