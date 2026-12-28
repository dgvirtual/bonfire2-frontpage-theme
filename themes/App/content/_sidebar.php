<?php
// The sidebar demonstrates the query API and the fragment helper.
$pages = [];
$promo = null;

try {
    $pages = content()->collection('pages')->published()->get();
    usort($pages, static fn ($a, $b): int => strcmp((string) $a->uri, (string) $b->uri));
} catch (Throwable) {
    $pages = [];
}

try {
    $promo = content()->fragment('demo-notice');
} catch (Throwable) {
    $promo = null;
}
?>
<x-sidebar-card title="Search the demo">
    <?= $this->include('content/_search_form') ?>
</x-sidebar-card>

<x-sidebar-card title="Content demo pages">
    <p class="small text-body-secondary">Listed with <code>content()->collection('pages')->published()->get()</code>.</p>
    <ul class="list-unstyled small mb-0">
        <?php foreach ($pages as $page) : ?>
            <?php $depth = max(0, substr_count((string) $page->uri, '/') - 1); ?>
            <li class="mb-1" style="padding-left: <?= $depth * 0.9 ?>rem">
                <a href="<?= esc($page->uri, 'attr') ?>"><?= esc($page->title) ?></a>
            </li>
        <?php endforeach ?>
    </ul>
</x-sidebar-card>

<?php if ($promo !== null) : ?>
    <x-sidebar-card title="<?= esc('Fragment: ' . $promo->title) ?>">
        <?= $promo->content() ?>
        <p class="small text-body-secondary mb-0 mt-2">
            Loaded with <code>content()->fragment('demo-notice')</code>.
            <a href="<?= site_url('content/fragments') ?>">How fragments work</a>
        </p>
    </x-sidebar-card>
<?php endif ?>
