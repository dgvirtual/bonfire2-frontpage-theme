<?= $this->extend('master') ?>

<?php $this->section('navbar') ?><?= $this->include('_navbar') ?><?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$color = (string) ($term->field('color', 'secondary') ?? 'secondary');
?>
<div class="row">
    <div class="col-md-9">
        <h1>Tag: <?= esc($term->title) ?></h1>
        <p class="lead">
            <?= esc((string) $term->count) ?> published
            <?= $term->count === 1 ? 'entry' : 'entries' ?>
            tagged <code><?= esc($term->slug) ?></code> across every collection.
        </p>

        <p>
            <span class="badge text-bg-<?= esc($color, 'attr') ?>"><?= esc($term->title) ?></span>
            <span class="small text-body-secondary ms-2">
                Term id <code><?= esc($term->id) ?></code> · taxonomy <code><?= esc($taxonomy->handle) ?></code>
            </span>
        </p>

        <?php if ($entries === []) : ?>
            <p>No published entries have this tag yet.</p>
        <?php else : ?>
            <?php foreach ($entries as $item) : ?>
                <article class="card mb-3">
                    <div class="card-body">
                        <h2 class="h5"><a href="<?= esc($item->uri ?? '#', 'attr') ?>"><?= esc($item->title) ?></a></h2>
                        <p class="small text-body-secondary mb-1">
                            <code><?= esc($item->collection) ?></code>
                            <?php if ($item->uri !== null) : ?>
                                · <code><?= esc($item->uri) ?></code>
                            <?php endif ?>
                        </p>
                        <?php if (($summary = $item->field('summary')) !== null && $summary !== '') : ?>
                            <p class="mb-0"><?= esc($summary) ?></p>
                        <?php endif ?>
                    </div>
                </article>
            <?php endforeach ?>
        <?php endif ?>

        <p class="small text-body-secondary mt-3">
            This page is rendered by <code>themes/App/content/tag.php</code> with
            <code>$term</code>, <code>$taxonomy</code> and <code>$entries</code>.
            See <a href="https://lonnieezell.github.io/Bonfire2/content/taxonomies/#term-pages">Term pages</a>.
        </p>
    </div>

    <div class="col-md-3">
        <?= $this->include('content/_sidebar') ?>
    </div>
</div>
<?php $this->endSection() ?>
