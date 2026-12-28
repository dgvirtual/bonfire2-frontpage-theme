<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Content demo routes. The home route stays in app/Config/Routes.php and the
// Content module adds its fallback route after every route of the app.

$routes->get('blog', static function (): string {
    $perPage = 10;

    try {
        $perPage = (int) globals('site')->field('posts_per_page', 10);
    } catch (Throwable) {
        // Use the default when the globals set is unavailable.
    }

    if ($perPage < 1) {
        $perPage = 10;
    }

    $query = content()->collection('blog')->published();

    return render('App', 'content/blog-index', [
        'entries' => $query->paginate($perPage),
        'pager'   => $query->pager(),
    ]);
});

$routes->get('search', static function (): string {
    $term  = trim((string) service('request')->getGet('q'));
    $query = content()->search($term);

    return render('App', 'content/search', [
        'term'    => $term,
        'results' => $query->paginate(10),
        'pager'   => $query->pager(),
    ]);
});

// A collection feed at a URL of our own. The built-in /feed/blog route also
// serves the same feed because $feedRoute is on in Config\Content.
$routes->get('blog/feed.xml', static fn () => content()->feed('blog'));
