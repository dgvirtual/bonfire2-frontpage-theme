---
id: f4d67b26-c174-4fe0-b08c-f0d770138afc
title: Content demo
summary: A working tour of the Bonfire2 Content module, built into this demo site.
seo_title: Bonfire2 Content demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/
docs_label: Bonfire2 Content documentation
tags: [content]
featured: true
---
This site is a working demo of Bonfire2's **Content** module: every page in this section is a Markdown file with YAML front matter in `content/collections/pages/`, indexed into the database and served at its own URI. The page you are reading is the root of the demo page tree, at `/content`.

## What is switched on

- `app/Config/Content.php` sets `$autoRoute`, `$autoSeo`, `$sitemap` and `$feedRoute` to `true`.
- `content/collections/pages.yaml` is a **structured** collection with `route: /{slug}` and `template: content/page`.
- `content/collections/blog.yaml` is a **dated** collection that hands each entry to `App\Modules\Bonfire2Home\Controllers\ContentBlog::show`.
- `content/collections/promos.yaml` is a **fragment** collection (`fragments: true`, no route).
- `content/navigation/main.yaml` builds the header menu; `navigation('main')` and `navigation('footer')` render it and the footer menu.
- `content/globals/site.yaml` feeds the site name and footer text through `globals('site')`.
- `content/taxonomies/tags.yaml` adds the `tags` taxonomy and its term pages at `/tags/{slug}`.

## The demo pages

Every page in this section is an entry in the `pages` collection. Their order and nesting live in `content/trees/collections/pages.yaml`, so URIs follow the tree: this page is `/content`, a child is `/content/getting-started`, and a grandchild is `/content/markdown/components`.

Start with [Getting started](/content/getting-started), then follow the sidebar. Each page explains the files and code behind the feature it shows and links to the matching section of the [Bonfire2 documentation](https://lonnieezell.github.io/Bonfire2/content/).

<x-callout type="tip" title="Edit this page">

Open **Content → Demo pages** in the admin, pick *Content demo*, change the body and save. The Markdown file in `content/collections/pages/` and the index update together. Or edit the file and run `php spark content:reindex`.

</x-callout>
