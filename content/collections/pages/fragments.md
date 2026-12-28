---
id: 681421bb-ae8a-4d54-9627-c193a161dd5c
title: Fragments
summary: Reusable content written once, shown in the sidebar and inside a page's blocks.
seo_title: Fragments demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/fragments/
docs_label: Fragments documentation
tags: [fragments, content]
featured: true
---
A fragment is an ordinary entry in a collection with `fragments: true` and no route. This demo has a `promos` collection (`content/collections/promos.yaml`) with one fragment, `content/collections/promos/demo-notice.md`.

## Two ways it is shown

- **From code** — the sidebar partial `themes/App/content/_sidebar.php` calls `content()->fragment('demo-notice')`. It returns the published entry or `null`, so a draft, scheduled or trashed fragment simply disappears from the page.
- **As a block** — the [Blocks and blueprints](/content/blocks) page has a `fragment` block among its `sections`. That block type is built in; its link is stored as a list with one UUID in the front matter, and its partial is `app/Views/blocks/fragment.php`.

The `promos` collection sets `template: content/fragment` only so that **Preview** in the admin can render a draft; fragments have no URI of their own.

Fragments can contain blocks and even other fragments. Bonfire stops cycles and nesting deeper than five levels, logging an error and rendering nothing for that block. Saving a fragment clears the Content page cache, so a cached page that embeds it shows the change on its next request.

See [Fragments](https://lonnieezell.github.io/Bonfire2/content/fragments/), [The fragment block](https://lonnieezell.github.io/Bonfire2/content/fragments/#the-fragment-block) and [Its partial](https://lonnieezell.github.io/Bonfire2/content/fragments/#its-partial).
