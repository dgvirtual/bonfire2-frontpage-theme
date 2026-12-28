---
id: 7f73dfd3-3972-4eca-af98-c4353e5fa8ad
title: SEO tags
summary: Title, description, canonical URL and Open Graph tags come from an entry and its blueprint.
seo_title: SEO demo — Bonfire2 Content
docs_url: https://lonnieezell.github.io/Bonfire2/content/seo/
docs_label: SEO documentation
tags: [seo, content]
featured: true
---
`$entry->seo()` returns the values for a page's `<title>`, description, canonical URL and Open Graph tags. The blueprints in this demo map them to fields:

```yaml
seo:
  title: seo_title
  description: summary
```

So `seo_title` and `summary` here override the entry's title and the first paragraph of the body. A missing or blank field falls back to the title and the body's first paragraph.

## How they reach the page

- **Template pages** — `$autoSeo = true` in `app/Config/Content.php` makes the fallback route call `content_seo($entry)` for collection templates such as `content/page`.
- **Controller pages** — `$autoSeo` never touches a collection that hands off to a controller, so `ContentBlog::show()` calls `content_seo($entry)` itself.
- **The layout** — `themes/App/master.php` prints `$viewMeta->render('meta')`, `'title'` and `'link'`. The `link` line renders the canonical URL; it was added to the frontpage theme for Content.

View the page source: this page has a description meta tag, Open Graph tags and a canonical link pointing at its URI on the site's `baseURL`.

See [Getting the values](https://lonnieezell.github.io/Bonfire2/content/seo/#getting-the-values), [Mapping fields in a blueprint](https://lonnieezell.github.io/Bonfire2/content/seo/#mapping-fields-in-a-blueprint) and [Doing it automatically](https://lonnieezell.github.io/Bonfire2/content/seo/#doing-it-automatically).
