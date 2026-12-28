<?php

namespace Config;

use Bonfire\Content\Config\Content as BonfireContent;

class Content extends BonfireContent
{
    /**
     * Serve entries at their URIs through the Content fallback route.
     */
    public bool $autoRoute = true;

    /**
     * Add an entry's SEO tags to pages rendered from a collection's template.
     */
    public bool $autoSeo = true;

    /**
     * Serve the sitemap at /sitemap.xml.
     */
    public bool $sitemap = true;

    /**
     * Serve each collection's RSS feed at /feed/{collection}.
     */
    public bool $feedRoute = true;
}
