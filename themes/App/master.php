<!doctype html>
<html lang="<?= service('request')->getLocale() ?>">

<head>
    <?= $viewMeta->render('meta') ?>

    <?= $viewMeta->render('title') ?>

    <?= $viewMeta->render('link') ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <?= asset_link('app/css/app.css', 'css') ?>

    <?= asset_link('other/components/font-awesome/css/all.css', 'css') ?>

    <?= $this->renderSection('styles') ?>

    <?= $viewMeta->render('style') ?>

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <?= asset_link('app/js/app.js', 'js') ?>
</head>

<body>
    <aside id="alerts-wrapper">
        {alerts}
    </aside>

    <?= $this->renderSection('navbar') ?>

    <div class="container-fluid main-content">
        <!-- Main Content -->
        <?= $this->renderSection('main') ?>
    </div>

    <?php
    // Globals and navigation menus come from the Content module. Guard the
    // calls so the theme still renders if Content is not installed.
    $footerText  = null;
    $footerItems = [];

    if (function_exists('globals')) {
        try {
            $footerText = globals('site')->field('footer_text');
        } catch (Throwable) {
            // The globals set is missing or invalid.
        }
    }

    if (function_exists('navigation')) {
        try {
            $footerItems = navigation('footer');
        } catch (Throwable) {
            // The footer menu is missing or invalid.
        }
    }
    ?>

    <footer class="text-center mt-4">
        <?php if ($footerItems !== []) : ?>
            <ul class="list-inline small mb-2">
                <?php foreach ($footerItems as $item) : ?>
                    <li class="list-inline-item">
                        <a href="<?= esc($item->url, 'attr') ?>"<?= $item->active ? ' aria-current="page"' : '' ?>><?= esc($item->title) ?></a>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>

        <?php if ($footerText !== null && $footerText !== '') : ?>
            <p class="small text-body-secondary mb-1"><?= esc($footerText) ?></p>
        <?php endif ?>

        <p>&copy; 2020 – <?= date('Y') ?> Lonnie Ezell and contributors. Distributed under the <a href="https://choosealicense.com/licenses/mit/">MIT License</a>
            <br>Page rendered in {elapsed_time} seconds. Environment: <?= ENVIRONMENT ?>
        </p>
    </footer>

    <?= $viewMeta->render('script') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>