---
id: 22f75afb-add7-49d7-a23d-02cfd5344523
title: Navigation menus
summary: The header and footer menus are built in the admin from YAML trees and rendered with navigation().
seo_title: Navigation menus demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/navigation/
docs_label: Navigation menus documentation
tags: [navigation, content]
featured: true
---
The header menu you are using is the `main` navigation menu. Its config is `content/navigation/main.yaml` (title, `max_depth`, and the collections it may link to) and its links are in `content/trees/navigation/main.yaml`.

An item either links to an **entry by id** or has a **URL and a title**. Because the entry's URL is taken from the index, renaming the entry's slug or moving it in the `pages` tree changes the menu without editing it. The footer is a second menu, `footer`, rendered in `themes/App/master.php`.

## How it is rendered

`themes/App/_navigation.php` renders `navigation('main')` as a Bootstrap navbar, and `themes/App/_navbar.php` includes it on every page (the home page's `_navbar` view includes the same partial). Each item is a `Bonfire\Content\NavigationItem` with `title`, `url`, `active` and `children`. Items marked `active` carry `aria-current="page"`; a parent of the current page is not marked active.

Items are skipped, along with their children, when the linked entry is a draft, scheduled, in the trash, missing from the index, or has no URI. External links use `https://` URLs; links to your own pages use a path such as `/blog`.

Edit the menus at **Content → Main menu** and **Content → Footer menu** (`/admin/navigation/main`), where you can add entry links or custom links, drag to reorder and nest them, and override an entry's title for that menu.

See [Creating a menu](https://lonnieezell.github.io/Bonfire2/content/navigation/#creating-a-menu), [Showing a menu](https://lonnieezell.github.io/Bonfire2/content/navigation/#showing-a-menu) and [The sample partial](https://lonnieezell.github.io/Bonfire2/content/navigation/#the-sample-partial).
