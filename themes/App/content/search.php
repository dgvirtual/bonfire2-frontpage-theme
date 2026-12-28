<?= $this->extend('master') ?>

<?php $this->section('navbar') ?><?= $this->include('_navbar') ?><?php $this->endSection() ?>

<?php $this->section('main') ?>
<div class="row">
    <div class="col-md-9">
        <h1>Search</h1>

        <?= $this->include('content/_search_form') ?>

        <?php if ($term === '') : ?>
            <p class="mt-3">
                Type a term above. The search covers every collection except fragment collections,
                matching titles, bodies and blocks as plain text.
            </p>
        <?php elseif ($results === []) : ?>
            <p class="mt-3">No published entries contain “<?= esc($term) ?>”.</p>
        <?php else : ?>
            <p class="mt-3">
                <?= count($results) ?> result<?= count($results) === 1 ? '' : 's' ?> on this page for “<?= esc($term) ?>”.
            </p>

            <?php foreach ($results as $item) : ?>
                <article class="card mb-3">
                    <div class="card-body">
                        <h2 class="h5">
                            <?php if ($item->uri !== null) : ?>
                                <a href="<?= esc($item->uri, 'attr') ?>"><?= esc($item->title) ?></a>
                            <?php else : ?>
                                <?= esc($item->title) ?>
                            <?php endif ?>
                        </h2>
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

            <?= $pager->links() ?>
        <?php endif ?>

        <p class="small text-body-secondary mt-3">
            This page is the route <code>/search</code> in <code>app/Modules/Bonfire2Home/Config/Routes.php</code>,
            which runs <code>content()->search($term)-&gt;paginate(10)</code>.
            See <a href="https://lonnieezell.github.io/Bonfire2/content/query_api/#a-search-page">A search page</a>.
        </p>
    </div>

    <div class="col-md-3">
        <?= $this->include('content/_sidebar') ?>
    </div>
</div>
<?php $this->endSection() ?>
