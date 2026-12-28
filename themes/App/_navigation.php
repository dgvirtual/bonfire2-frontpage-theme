<?php
/**
 * Renders a Content navigation menu as a Bootstrap nav.
 *
 * Variables (all optional):
 *   $handle   menu handle, default 'main'
 *   $class    class of the top-level <ul>
 *   $dropdown whether nested items render as a dropdown, default true
 */

$handle   = $handle ?? 'main';
$class    = $class ?? 'navbar-nav nav-pills gap-2 ms-auto mb-2 mb-lg-0';
$dropdown = $dropdown ?? true;

$items = [];

if (function_exists('navigation')) {
    try {
        $items = navigation($handle);
    } catch (Throwable) {
        $items = [];
    }
}
?>
<?php if ($items === []) : ?>
    <ul class="<?= esc($class, 'attr') ?>">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('content') ?>">Content demo</a></li>
    </ul>
<?php else : ?>
    <ul class="<?= esc($class, 'attr') ?>">
        <?php foreach ($items as $item) : ?>
            <?php if ($dropdown && $item->children !== []) : ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle<?= $item->active ? ' active' : '' ?>" href="<?= esc($item->url, 'attr') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= esc($item->title) ?></a>
                    <ul class="dropdown-menu">
                        <?php foreach ($item->children as $child) : ?>
                            <?php if ($child->children !== []) : ?>
                                <li><h6 class="dropdown-header"><?= esc($child->title) ?></h6></li>
                                <?php foreach ($child->children as $grandchild) : ?>
                                    <li>
                                        <a class="dropdown-item<?= $grandchild->active ? ' active' : '' ?>" href="<?= esc($grandchild->url, 'attr') ?>"<?= $grandchild->active ? ' aria-current="page"' : '' ?>><?= esc($grandchild->title) ?></a>
                                    </li>
                                <?php endforeach ?>
                            <?php else : ?>
                                <li>
                                    <a class="dropdown-item<?= $child->active ? ' active' : '' ?>" href="<?= esc($child->url, 'attr') ?>"<?= $child->active ? ' aria-current="page"' : '' ?>><?= esc($child->title) ?></a>
                                </li>
                            <?php endif ?>
                        <?php endforeach ?>
                    </ul>
                </li>
            <?php else : ?>
                <li class="nav-item">
                    <a class="nav-link<?= $item->active ? ' active' : '' ?>" href="<?= esc($item->url, 'attr') ?>"<?= $item->active ? ' aria-current="page"' : '' ?>><?= esc($item->title) ?></a>
                </li>
                <?php foreach ($item->children as $child) : ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $child->active ? ' active' : '' ?>" href="<?= esc($child->url, 'attr') ?>"<?= $child->active ? ' aria-current="page"' : '' ?>><?= esc($child->title) ?></a>
                    </li>
                <?php endforeach ?>
            <?php endif ?>
        <?php endforeach ?>
    </ul>
<?php endif ?>
