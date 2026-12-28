---
id: 459668ad-87bd-44fe-b480-79984215cb9b
title: Routing, previews and caching
summary: How entries get their URIs, how the blog hands off to a controller, and what autoRoute adds.
seo_title: Routing demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/routing/
docs_label: Routing documentation
tags: [routing, content]
featured: true
---
Setting `$autoRoute = true` in `app/Config/Content.php` adds a fallback route after every route of your own. A request that no other route matches is looked up by URI in the content index and served through its collection's `template` or `controller`.

## The demo routes

- **Pages** — `content/collections/pages.yaml` has `route: /{slug}` and `template: content/page`. Templates are looked up in the App theme first (`themes/App/content/page.php`) and then in `app/Views`.
- **Blog** — `content/collections/blog.yaml` has `route: /blog/{slug}` and hands each entry to `App\Modules\Bonfire2Home\Controllers\ContentBlog::show`, which calls `content_seo($entry)` and renders `themes/App/content/blog-show.php`.
- **Listing and search** — `/blog` and `/search` are ordinary routes in `app/Modules/Bonfire2Home/Config/Routes.php`; they use the query API. Your routes always win over the fallback route.
- **Redirects** — `/demo` is in `content/redirects.yaml` and answers with a `301` to `/content`. Old URIs are written there when a page moves or is renamed.
- **Previews** — **Preview** on an entry form creates a signed `/content-preview/{id}` link that renders a draft or scheduled entry through the same template or controller.

## Caching

The blog collection sets `cache: 60`, so a guest's repeat `GET` of a blog page is served from the cache for 60 seconds without rendering the template. Only the fallback route's pages are cached, only for guests and only when there is no query string. Saving an entry, moving pages, saving a term or menu, or reindexing clears all cached Content pages.

See [Turning it on](https://lonnieezell.github.io/Bonfire2/content/routing/#turning-it-on), [Handing off to a controller](https://lonnieezell.github.io/Bonfire2/content/routing/#handing-off-to-a-controller), [Redirects](https://lonnieezell.github.io/Bonfire2/content/routing/#redirects) and [Caching](https://lonnieezell.github.io/Bonfire2/content/routing/#caching).
