---
id: fbdd9eae-46c9-408e-85bd-97016d1c10f7
title: Pages and structures
summary: How the Demo pages collection keeps its entries in a tree and gives them nested URIs.
seo_title: Pages and structures demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/structure/
docs_label: Pages and structures documentation
tags: [structure, content]
featured: true
---
The `pages` collection is **structured**. Its config sets `structure: true`, `max_depth: 3` and `route: /{slug}`, so each entry gets a parent, a position among its siblings and a URI built from the slugs of its parents:

- `/content` is the root entry.
- `/content/getting-started` is a child of it.
- `/content/markdown/components` is a grandchild, three levels deep.

The order and nesting live in `content/trees/collections/pages.yaml` as a nested list of entry **ids** (the UUIDs stamped into each file's front matter). Renaming a file or moving a page keeps the id, so its place in the tree and its inbound links survive.

The breadcrumb at the top of this page is built by splitting the entry's URI and calling `content()->findByUri('/content')` for each parent, which is the same lookup the fallback route uses.

## Moving and redirecting

Move pages by dragging them in the **collection panel** beside the collection's list in the admin; each drop is saved as soon as you let go. When a page's URI changes, the old URI is written to `content/redirects.yaml` and a request for it gets a `301` to the new one. Deleting a page moves its whole branch to the trash; restoring it brings the branch back.

See [The tree file](https://lonnieezell.github.io/Bonfire2/content/structure/#the-tree-file), [Moving pages](https://lonnieezell.github.io/Bonfire2/content/structure/#moving-pages) and [Redirects](https://lonnieezell.github.io/Bonfire2/content/routing/#redirects).
