<?php
$type    = $type ?? 'info';
$aliases = ['tip' => 'info', 'note' => 'info'];
$type    = $aliases[$type] ?? $type;
$allowed = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];

if (! in_array($type, $allowed, true)) {
    $type = 'info';
}

$title = $title ?? null;
?>
<div class="alert alert-<?= $type ?>" role="alert">
    <?php if ($title !== null && $title !== '') : ?>
        <h4 class="alert-heading h5"><?= esc($title) ?></h4>
    <?php endif ?>
    <?= $slot ?? '' ?>
</div>
