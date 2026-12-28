---
id: d4058cd7-bcd6-44af-9777-3841449f6f2e
title: Extending the frontpage theme
summary: The files added to bonfire2-frontpage-theme to render the Content demo.
seo_title: Extending the frontpage theme
docs_url: https://lonnieezell.github.io/Bonfire2/building_sites/components/
docs_label: Building sites with Bonfire2
tags: [theme, content]
featured: true
---
The demo extends the `bonfire2-frontpage-theme` repository rather than the app's own code. That keeps the theme, its templates and the demo content in one place, copied into the app by `refresh-themes.sh`.

## In the App theme (`themes/App`)

- `master.php` renders `$viewMeta->render('link')` for the canonical URL, the `site` globals' footer text and the `footer` navigation menu.
- `_navbar.php` and `_navigation.php` render `navigation('main')` as a Bootstrap navbar with dropdowns for nested items.
- `Components/callout.php` adds `<x-callout>` for Markdown and views.
- `content/page.php` renders a page or showcase entry: breadcrumb via `findByUri()`, body, blocks, docs link, tags.
- `content/blog-index.php`, `content/blog-show.php`, `content/tag.php`, `content/search.php` and `content/fragment.php` render the other page types.
- `content/_sidebar.php` lists the demo pages and the `demo-notice` fragment; `content/_search_form.php` is the shared search form.

## Outside the theme

- `app/Views/blocks/` holds the block partials: `hero.php`, `text.php`, `feature-grid.php`, `cta.php` and the built-in `fragment.php`.
- `app/Modules/Bonfire2Home/` gains `Config/Routes.php` (the `/blog`, `/search` and `/blog/feed.xml` routes), `Controllers/ContentBlog.php` (the blog controller hand-off) and a `_navbar.php` that includes the theme's navigation.
- `app/Config/Content.php`, `content/` and `resources/blueprints/` are copied from the repository by `refresh-themes.sh`.

See [View Components](https://lonnieezell.github.io/Bonfire2/building_sites/components/) and [Why themes are published into your app](https://lonnieezell.github.io/Bonfire2/intro/published_themes/).
