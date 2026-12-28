<?= $this->extend('master') ?>

<?php $this->section('navbar') ?><?= $this->include('_navbar') ?><?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
// Breadcrumb parents come from the same index lookup the fallback route uses.
$crumbs   = [];
$segments = array_values(array_filter(explode('/', trim((string) $entry->uri, '/'))));
$path     = '';

foreach ($segments as $index => $segment) {
    $path .= '/' . $segment;

    if ($index === count($segments) - 1) {
        break;
    }

    try {
        $parent = content()->findByUri($path);
    } catch (Throwable) {
        $parent = null;
    }

    if ($parent !== null) {
        $crumbs[] = $parent;
    }
}

$summary   = $entry->field('summary');
$docsUrl   = $entry->field('docs_url');
$docsLabel = $entry->field('docs_label', 'Read the docs');
$tags      = [];

foreach ((array) $entry->field('tags', []) as $slug) {
    try {
        $term = content()->term('tags', (string) $slug);
    } catch (Throwable) {
        $term = null;
    }

    $tags[] = [
        'slug'  => (string) $slug,
        'title' => $term?->title ?? (string) $slug,
        'color' => (string) ($term?->field('color', 'secondary') ?? 'secondary'),
    ];
}

$blocks = $entry->blocks('sections');
?>
<div class="row">
    <div class="col-md-9">
        <?php if ($crumbs !== []) : ?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                    <?php foreach ($crumbs as $crumb) : ?>
                        <li class="breadcrumb-item"><a href="<?= esc($crumb->uri, 'attr') ?>"><?= esc($crumb->title) ?></a></li>
                    <?php endforeach ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= esc($entry->title) ?></li>
                </ol>
            </nav>
        <?php endif ?>

        <article>
            <h1><?= esc($entry->title) ?></h1>

            <?php if ($summary !== null && $summary !== '') : ?>
                <p class="lead"><?= esc($summary) ?></p>
            <?php endif ?>

            <?php if ($tags !== []) : ?>
                <p class="mb-3">
                    <?php foreach ($tags as $tag) : ?>
                        <a class="badge text-bg-<?= esc($tag['color'], 'attr') ?> text-decoration-none me-1" href="<?= esc(site_url('tags/' . $tag['slug']), 'attr') ?>"><?= esc($tag['title']) ?></a>
                    <?php endforeach ?>
                </p>
            <?php endif ?>

            <div class="entry-body">
                <?= $entry->content() ?>
            </div>

            <?php if ($blocks->count() > 0) : ?>
                <div class="content-blocks mt-4">
                    <?= $blocks->render() ?>
                </div>
            <?php endif ?>

            <?php if ($docsUrl !== null && $docsUrl !== '') : ?>
                <p class="mt-4">
                    <a class="btn btn-outline-primary" href="<?= esc($docsUrl, 'attr') ?>" rel="noopener"><?= esc($docsLabel) ?></a>
                </p>
            <?php endif ?>

            <footer class="mt-4 pt-2 border-top small text-body-secondary">
                Collection <code><?= esc($entry->collection) ?></code>
                · blueprint <code><?= esc($entry->blueprint ?? 'default') ?></code>
                · URI <code><?= esc($entry->uri ?? '') ?></code>
                · id <code><?= esc($entry->id) ?></code>
            </footer>
        </article>
    </div>

    <div class="col-md-3">
        <?= $this->include('content/_sidebar') ?>
    </div>
</div>
<?php $this->endSection() ?>
