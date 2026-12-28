<?php

namespace App\Modules\Bonfire2Home\Controllers;

use Bonfire\Content\Entry;

/**
 * Renders the blog posts handed over by the Content fallback route's
 * controller hand-off (see content/collections/blog.yaml).
 */
class ContentBlog extends AppController
{
    /**
     * Shows one published blog entry.
     */
    public function show(Entry $entry): string
    {
        // $autoSeo only applies to collection templates, so a collection that
        // hands off to a controller calls content_seo() itself.
        content_seo($entry);

        return $this->render('content/blog-show', ['entry' => $entry]);
    }
}
