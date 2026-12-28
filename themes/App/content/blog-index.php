<?= $this->extend('master') ?>

<?php $this->section('navbar') ?><?= $this->include('_navbar') ?><?php $this->endSection() ?>

<?php $this->section('main') ?>
<div class="row">
    <div class="col-md-9">
        <h1>Blog</h1>
        <p class="lead">
            The dated <code>blog</code> collection, listed with the query API recipe:
            <code>content()-&gt;collection('blog')-&gt;published()-&gt;paginate($perPage)</code>.
        </p>

        <?php foreach ($entries as $entry) : ?>
            <?php $tags = (array) $entry->field('tags', []); ?>
            <article class="card mb-3">
                <div class="card-body">
                    <h2 class="h5"><a href="<?= esc($entry->uri, 'attr') ?>"><?= esc($entry->title) ?></a></h2>
                    <p class="small text-body-secondary mb-2">
                        <?= $entry->publishedAt !== null ? esc(app_date($entry->publishedAt)) : '' ?>
                        · slug <code><?= esc($entry->slug) ?></code>
                    </p>
                    <?php if (($summary = $entry->field('summary')) !== null && $summary !== '') : ?>
                        <p class="mb-2"><?= esc($summary) ?></p>
                    <?php endif ?>
                    <?php if ($tags !== []) : ?>
                        <p class="mb-0">
                            <?php foreach ($tags as $tag) : ?>
                                <a class="badge text-bg-secondary text-decoration-none me-1" href="<?= esc(site_url('tags/' . $tag), 'attr') ?>"><?= esc((string) $tag) ?></a>
                            <?php endforeach ?>
                        </p>
                    <?php endif ?>
                </div>
            </article>
        <?php endforeach ?>

        <?= $pager->links() ?>

        <p class="small text-body-secondary mt-3">
            The route is in <code>app/Modules/Bonfire2Home/Config/Routes.php</code>.
            See <a href="https://lonnieezell.github.io/Bonfire2/content/query_api/#listing-a-collection">Listing a collection</a>.
        </p>
    </div>

    <div class="col-md-3">
        <?= $this->include('content/_sidebar') ?>
    </div>
</div>
<?php $this->endSection() ?>
