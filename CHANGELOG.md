# Changelog

## 2026-12-28 (Content demo)

- Added a demo of the Bonfire2 Content module: structured `pages` collection,
  dated `blog` collection served through a controller, `promos` fragment
  collection, `tags` taxonomy with term pages, `site` globals, `main` and
  `footer` navigation menus, block types and partials, a search page, feeds and
  a sitemap.
- Added `themes/App/content/*` templates, `themes/App/_navbar.php`,
  `themes/App/_navigation.php` and the `x-callout` component.
- Added `master.php` canonical link output, footer menu and globals footer text.
- Added `app/Modules/Bonfire2Home/Config/Routes.php` and
  `Controllers/ContentBlog.php`; `_navbar.php` now renders the theme navbar.
- The frontpage now links to the Content demo.
- Added `content/`, `resources/blueprints/` and `app/Config/Content.php` for
  the demo; `refresh-themes.sh` copies them into the app.

## 2025-02-10 (initial code)

- Initial commit
