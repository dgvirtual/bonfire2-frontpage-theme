---
id: 858dd1d5-a9f6-4eac-b8a9-862e553dce17
title: Pages (module)
summary: The original database-backed Pages module, sitting beside the newer file-based Content module.
seo_title: Pages (module) — Bonfire2 demo
docs_url: https://github.com/dgvirtual/bonfire2-pages-module
docs_label: Pages module repository
tags: [pages-module, content]
featured: true
---
This site has pages written in two different ways. The **Content** module is the new, file-first way: the pages in this demo are Markdown files in `content/collections/pages/`, indexed and served by `content()`. The **Pages** module is the older way: a custom admin module that keeps pages in the `pages` database table.

## The Pages module (old way)

The Pages module lives in `app/Modules/Pages` (copied from `bonfire2-pages-module`). It is a complete example of a Bonfire admin module and manages records in the `pages` table: title, HugeRTE HTML content, excerpt, URL slug, a category and Bonfire meta information (published state, author details). Pages are soft-deleted, appear in the Recycler, dashboard widgets and global search, and are edited under **Content → Pages** in the admin at `/admin/pages`.

They are not files: they do not live in `content/`, have no blueprints or blocks, and are not part of the Content tree or `content()` queries.

## The Content module (new way)

The [Content demo](/content) shows the file-based approach: Markdown and YAML files in `content/`, blueprints in `resources/blueprints/`, tree files for order and nesting, blocks, fragments, taxonomies and globals. Everything is in version control and the database only holds a rebuildable index.

## The three Page categories

The Pages module classifies each page with one of three categories from `PagesModel::$pageCategories`. The labels come from `App\Modules\Pages\Language/lt/Pages.php`:

| Key | Label (lt) | Meaning |
|---|---|---|
| `News` | Naujiena | A news item |
| `Article` | Straipsnis | A longer article |
| `Page` | Puslapis | A static information page |

<x-callout type="note" title="Two systems side by side">

Both can live on the same site. Open **Content → Demo pages** for the file-based entries in `content/collections/pages/`, and **Content → Pages** (`/admin/pages`) for the database records of the old module. This page is itself an entry in the Content mechanism, written to describe the other one.

</x-callout>
