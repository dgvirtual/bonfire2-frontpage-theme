---
id: d98232bf-6fbe-454a-9d35-efc60062d1b5
title: Query API, lists and search
summary: The blog listing, the search page and the sidebar all read the content index through content().
seo_title: Query API demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/query_api/
docs_label: Query API documentation
tags: [query-api, content]
featured: true
---
`content()` is the entry point to the query API. It reads the index, not the files, and works with or without routing and themes.

## Where the demo uses it

- **Blog listing** — the `/blog` route runs `content()->collection('blog')->published()->paginate($perPage)` and passes the entries and `$pager` to `themes/App/content/blog-index.php`. The entry count comes from `globals('site')->field('posts_per_page')`.
- **Search** — `/search?q=...` runs `content()->search($term)->paginate(10)`. It searches titles, bodies and blocks as plain text, across every collection except fragment collections. Try [searching for "blocks"](/search?q=blocks).
- **Tag pages** — `$term->entries()` returns a term's published entries; `whereTerm()` is the query method behind that and can be composed with `orderBy()` or `paginate()`.
- **Sidebar** — `themes/App/content/_sidebar.php` lists the demo pages with `content()->collection('pages')->published()->get()`.
- **Breadcrumbs** — `content()->findByUri('/content')` finds a parent page from its URI.
- **Related entries** — blog posts have a `related` field of type `entries`; `$entry->entries('related')` returns the linked entries, skipping missing or trashed ones.

```php
$posts = content()->collection('blog')->published()->orderBy('title')->get();
$php   = content()->collection('blog')->whereTerm('tags', 'blocks')->get();
$tags  = content()->terms('tags'); // each Term has ->count
```

Call `published()` on anything public: without it, a query includes drafts and scheduled entries.

See [Listing a collection](https://lonnieezell.github.io/Bonfire2/content/query_api/#listing-a-collection), [Searching](https://lonnieezell.github.io/Bonfire2/content/query_api/#searching) and [A search page](https://lonnieezell.github.io/Bonfire2/content/query_api/#a-search-page).
