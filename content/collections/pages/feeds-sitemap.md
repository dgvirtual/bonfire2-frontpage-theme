---
id: 832918f4-4fe3-4439-aa01-90586db90894
title: Feeds and sitemap
summary: An RSS feed for each collection and an XML sitemap of every published entry.
seo_title: Feeds and sitemap demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/feeds_and_sitemaps/
docs_label: Feeds and sitemaps documentation
tags: [feeds, content]
featured: true
---
`content()->feed($collection)` returns an RSS 2.0 response for a collection's published entries, and `content()->sitemap()` returns an XML sitemap of every collection's published entries.

## What this demo serves

- [Blog RSS feed](/feed/blog) — the built-in route, switched on by `$feedRoute = true` in `app/Config/Content.php`.
- [Custom blog feed](/blog/feed.xml) — an ordinary route in `app/Modules/Bonfire2Home/Config/Routes.php` that returns `content()->feed('blog')`.
- [Sitemap](/sitemap.xml) — the built-in route, switched on by `$sitemap = true`.

Your own routes win over the built-in ones, so `/blog/feed.xml` could replace `/feed/blog` for the blog if you wanted a URL of your own. Both list the same entries the fallback route serves: published, past their `published_at`, and with a URI. Drafts, scheduled entries, trashed entries and collections without a `route` are left out.

The feed's items carry the entry's title, link, `guid` and `pubDate`; the description is left to your own view. The sitemap has one `<loc>` per entry in alphabetical order.

See [Feeds](https://lonnieezell.github.io/Bonfire2/content/feeds_and_sitemaps/#feeds), [The built-in feed route](https://lonnieezell.github.io/Bonfire2/content/feeds_and_sitemaps/#the-built-in-feed-route) and [Sitemap](https://lonnieezell.github.io/Bonfire2/content/feeds_and_sitemaps/#sitemap).
