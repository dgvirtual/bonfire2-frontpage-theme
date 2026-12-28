---
id: c92d718a-ee43-4fd4-935d-8ebd5d2f3131
title: Taxonomies
summary: Tags stored as term files, attached to entries in front matter, with a page for each term.
seo_title: Taxonomies demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/taxonomies/
docs_label: Taxonomies documentation
tags: [taxonomies, content]
featured: true
---
The `tags` taxonomy is defined by `content/taxonomies/tags.yaml`, which gives its term pages a route and a template:

```yaml
title: Tags
route: /tags/{slug}
template: content/tag
```

Each term is a small YAML file in `content/taxonomies/tags/`, such as `content/taxonomies/tags/blocks.yaml`. Its filename is the slug, and its keys come from the term blueprint `resources/blueprints/taxonomies/tags.yaml`, which adds a `color` select to the title.

Entries hold their terms as slugs in front matter:

```yaml
tags: [structure, content]
```

Both the `pages` and `blog` collections list `tags` in their `taxonomies` key, and the `post` blueprint uses a `terms` field so editors tick tags in the admin. The reindex fills the `content_terms` and `content_entry_terms` tables that queries and term pages read.

With `$autoRoute` on, `/tags/blocks` renders `themes/App/content/tag.php` with `$term`, `$taxonomy` and `$entries` — the term's published entries from every collection. Try the tag links on this page or visit [the Blocks tag](/tags/blocks).

See [Taxonomy config](https://lonnieezell.github.io/Bonfire2/content/taxonomies/#taxonomy-config), [Tagging entries](https://lonnieezell.github.io/Bonfire2/content/taxonomies/#tagging-entries) and [Term pages](https://lonnieezell.github.io/Bonfire2/content/taxonomies/#term-pages).
