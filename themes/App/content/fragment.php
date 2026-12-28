<?= $this->extend('master') ?>

<?php $this->section('navbar') ?><?= $this->include('_navbar') ?><?php $this->endSection() ?>

<?php $this->section('main') ?>
<div class="row">
    <div class="col-md-9">
        <h1>Fragment: <?= esc($entry->title) ?></h1>

        <div class="alert alert-secondary" role="alert">
            A fragment has no URI of its own. You are seeing
            <code>content/collections/promos/<?= esc($entry->slug) ?>.md</code>
            through the collection's <code>template: content/fragment</code>, which is what
            the admin's <strong>Preview</strong> link uses.
        </div>

        <div class="entry-body">
            <?= $entry->content() ?>
        </div>

        <p>
            <a href="<?= site_url('content/fragments') ?>">Back to the fragments demo</a>
            ·
            <a href="https://lonnieezell.github.io/Bonfire2/content/fragments/">Fragments documentation</a>
        </p>
    </div>

    <div class="col-md-3">
        <?= $this->include('content/_sidebar') ?>
    </div>
</div>
<?php $this->endSection() ?>
