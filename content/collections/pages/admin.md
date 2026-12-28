---
id: f5b40e04-ac18-4e9c-8f21-0e6ef0e86a75
title: Editing in the admin
summary: Collections, the panel, block and list editors, draft previews and the trash.
seo_title: Content admin demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/admin/
docs_label: Editing entries documentation
tags: [admin, content]
featured: true
---
Log in and open **Content** in the sidebar. There is an item for each collection in `content/collections/`, for each taxonomy and navigation menu, and for the `site` globals set.

## What to try

- **Collection panel** — every entry form has a panel beside it listing every entry in the collection. In the structured `pages` collection it is the page tree: drag a page by its handle to reorder it or nest it under another page.
- **Entry forms** — built from the blueprint. `Demo pages` has `sections`, a `terms` field for tags and a two-column Details section; `Blog` adds `related` entries. A save writes the Markdown file and updates the index in the same request.
- **Blocks and lists** — open *Blocks and blueprints* and try **Add block**, **Duplicate**, **Move**, or open the feature grid's `items` list and add a row.
- **Markdown preview** — a `markdown` field has Write and Preview tabs.
- **Draft preview** — the blog contains the draft `draft-preview-demo.md`. Open it and press **Preview** for a signed `/content-preview/{id}` link that renders it as the site will, even though it is unpublished.
- **Search** — the admin search box finds entries under **Content**. `content()->search()` on the site does not find the draft, but the admin search does.
- **Trash and Recycler** — **Delete** moves files to `content/.trash/`; restore and purge them under **Tools → Recycler**, as *Content entries*.

Permissions are `content.access`, `content.edit`, `content.publish`, `content.delete` and `content.structure`. After updating Bonfire run `php spark bonfire:permissions` to grant them to `superadmin` and `admin`.

See [Permissions](https://lonnieezell.github.io/Bonfire2/content/admin/#permissions), [The collection panel](https://lonnieezell.github.io/Bonfire2/content/admin/#the-collection-panel), [Editing blocks](https://lonnieezell.github.io/Bonfire2/content/admin/#editing-blocks), [Editing lists](https://lonnieezell.github.io/Bonfire2/content/admin/#editing-lists) and [Previewing a draft](https://lonnieezell.github.io/Bonfire2/content/admin/#previewing-a-draft).
