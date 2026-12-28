---
id: 7d082f91-5608-4f07-b99e-5ce9cbd7b4aa
title: Getting started with Content
summary: The files that make an entry, from the collection config to the template that renders it.
seo_title: Getting started with Bonfire2 Content
docs_url: https://lonnieezell.github.io/Bonfire2/content/getting_started/
docs_label: Getting started guide
tags: [content]
featured: true
---
Content is file-first. A collection is a YAML file, an entry is a Markdown file, and its admin form is a blueprint. The database holds only an index that can be rebuilt from the files.

## The four pieces

1. **Config** — `app/Config/Content.php` turns on `$autoRoute` (serves entries at their URIs), `$autoSeo` (adds SEO tags to template pages), `$sitemap` (`/sitemap.xml`) and `$feedRoute` (`/feed/{collection}`).
2. **Collection** — `content/collections/pages.yaml` names the blueprints, route, template and taxonomies of a group of entries.
3. **Blueprint** — `resources/blueprints/collections/pages/page.yaml` describes the admin form: fields, sections, validation and the `seo` mapping.
4. **Entry** — `content/collections/pages/getting-started.md` is this page. Front matter holds the fields; the Markdown body is rendered with `$entry->content()`.

## Index and commands

The admin updates the index when it saves an entry. After editing files by hand, run:

```bash
php spark content:reindex
```

`php spark content:scaffold pages` can write starting index and show views for a collection, and `php spark make:block <type>` writes a new block type and its partial.

See [Getting started](https://lonnieezell.github.io/Bonfire2/content/getting_started/), [Collections](https://lonnieezell.github.io/Bonfire2/content/collections/) and [The index and deploys](https://lonnieezell.github.io/Bonfire2/content/the_index/).
