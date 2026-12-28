---
id: bc0a331f-8a94-403d-b488-b55d94db1b49
title: The index and deploys
summary: How the content index is built, when to reindex, and how this demo reaches bonfire2.lapas.info.
seo_title: The index and deploys demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/the_index/
docs_label: The index and deploys documentation
tags: [deployment, content]
featured: true
---
Content's files are the source of truth, and the database holds an index of them. The admin updates the index when it saves. Files edited by hand need a reindex.

```bash
php spark content:reindex          # update the index to match the files
php spark content:reindex --fresh  # empty the index and rebuild it
```

In `development`, the first `content()` call in a request notices changes under `content/collections/` and reindexes by itself. It does not watch term files or tree files, so run `content:reindex` after editing those by hand. In production nothing happens automatically: run `content:reindex` as a deploy step, after migrations and after the files are in place.

## Known limits

- The content directory must be on one server, or on shared storage set as `$contentPath`.
- Bonfire does not commit or push what the admin saves. Edit in one place and move the files from there.
- Commit `content/redirects.yaml`; it holds old URIs that cannot be rebuilt. Add `content/.trash/` to `.gitignore`.
- Saving in the admin rewrites YAML front matter, so comments in entry front matter are dropped.

## How this demo gets to production

The `bonfire2-frontpage-theme` repository is the source of truth for the demo: the App theme templates and components, the block partials under `app/Views/blocks`, the `Bonfire2Home` module, `app/Config/Content.php`, `content/` and `resources/blueprints/`.

`./refresh-themes.sh` pulls that repository and copies those pieces into the app. To update `bonfire2.lapas.info`:

1. Copy the current `refresh-themes.sh` to `/var/www/bonfire2/` if it changed.
2. Run `./refresh-themes.sh` on the server.
3. Run `php spark migrate --all`, `php spark bonfire:permissions` and `php spark content:reindex`.

See [Building the index](https://lonnieezell.github.io/Bonfire2/content/the_index/#building-the-index), [When to reindex](https://lonnieezell.github.io/Bonfire2/content/the_index/#when-to-reindex) and [Constraints and known gaps](https://lonnieezell.github.io/Bonfire2/content/constraints/).
