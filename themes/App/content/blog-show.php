<?= $this->extend('master') ?>

<?php $this->section('navbar') ?><?= $this->include('_navbar') ?><?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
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

$related = $entry->entries('related');
?>
<div class="row">
    <div class="col-md-9">
        <article>
            <h1><?= esc($entry->title) ?></h1>

            <p class="small text-body-secondary">
                <?= $entry->publishedAt !== null ? esc(app_date($entry->publishedAt)) : '' ?>
                · slug <code><?= esc($entry->slug) ?></code>
                · collection <code><?= esc($entry->collection) ?></code>
            </p>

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

            <?php if ($related !== []) : ?>
                <section class="mt-4">
                    <h2 class="h5">Related entries</h2>
                    <ul>
                        <?php foreach ($related as $item) : ?>
                            <li>
                                <?php if ($item->isPublished() && $item->uri !== null) : ?>
                                    <a href="<?= esc($item->uri, 'attr') ?>"><?= esc($item->title) ?></a>
                                <?php else : ?>
                                    <?= esc($item->title) ?> <span class="badge text-bg-secondary">not published</span>
                                <?php endif ?>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </section>
            <?php endif ?>

            <?php if ($docsUrl !== null && $docsUrl !== '') : ?>
                <p class="mt-4">
                    <a class="btn btn-outline-primary" href="<?= esc($docsUrl, 'attr') ?>" rel="noopener"><?= esc($docsLabel) ?></a>
                </p>
            <?php endif ?>

            <footer class="mt-4 pt-2 border-top small text-body-secondary">
                Rendered by <code>App\Modules\Bonfire2Home\Controllers\ContentBlog::show()</code>,
                which calls <code>content_seo($entry)</code> before rendering this view.
            </footer>
        </article>
    </div>

    <div class="col-md-3">
        <?= $this->include('content/_sidebar') ?>
    </div>
</div>
<?php $this->endSection() ?>
