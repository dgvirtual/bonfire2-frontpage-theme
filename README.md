# Example App theme and frontpage module for use with Bonfire 2

## About

This repo holds example App theme and frontpage module for use with
[Bonfire 2](https://github.com/lonnieezell/Bonfire2), an admin panel for
CodeIgniter 4 projects. It showcases some possibilities of building sites with
Bonfire 2 tools.

Bonfire 2 only provides a full-blown Admin and Auth themes with related modules.

Bonfire 2 includes
[instructions how to build sites using the tools it provides](https://lonnieezell.github.io/Bonfire2/building_sites/overview/),
but there is no complete example. I followed the instructions and looked at
examples in Bonfire 2 code itself to implement this frontpage, for learning
purposes mostly. But my work might be useful for you as well.

## Features

- A complete App theme on par with Admin and Auth themes
- A working frontpage module built using Bonfire 2 tools
- Custom components demoing all the
  [view components](https://lonnieezell.github.io/Bonfire2/building_sites/components/)
  capabilities
- A working demo of the
  [Content module](https://lonnieezell.github.io/Bonfire2/content/): a structured
  `pages` collection, a dated `blog`, a `promos` fragment collection, a `tags`
  taxonomy with term pages, `site` globals, two navigation menus, block types,
  a search page, feeds and a sitemap. Each demo page explains how it is built
  and links to the matching documentation section.

## Content demo

The repository carries everything the demo needs, and `refresh-themes.sh`
installs it:

- `themes/App/content/` — page, blog, tag, search and fragment templates
- `themes/App/_navbar.php`, `themes/App/_navigation.php` — header built from
  `navigation('main')`; the footer menu and `site` globals are rendered in
  `themes/App/master.php`
- `themes/App/Components/callout.php` — `<x-callout>` used in Markdown
- `app/Views/blocks/` — partials for the `hero`, `text`, `feature-grid`, `cta`
  and built-in `fragment` blocks
- `app/Modules/Bonfire2Home/Config/Routes.php` — `/blog`, `/search` and
  `/blog/feed.xml`
- `app/Modules/Bonfire2Home/Controllers/ContentBlog.php` — the blog controller
  hand-off
- `app/Config/Content.php` — `$autoRoute`, `$autoSeo`, `$sitemap` and
  `$feedRoute` on
- `content/` — collections, entries, taxonomies, terms, trees, globals,
  navigation menus and `redirects.yaml`
- `resources/blueprints/` — collection, taxonomy, globals and block blueprints

After the files are in place (and after pulling the repository on a server), run:

```bash
php spark migrate --all
php spark bonfire:permissions
php spark content:reindex
```

The demo pages live under `/content`; other entry points are `/blog`,
`/search`, `/tags/{slug}`, `/feed/blog`, `/blog/feed.xml` and `/sitemap.xml`.

The repository is the source of truth for the demo content: edits saved in the
admin on a server are overwritten by the next `refresh-themes.sh` unless they
are copied back and committed.



## Installation

You should have Codeigniter 4 framework with Bonfire 2 installed (refer to
Bonfire 2 docs to learn how to do that).

1. Overwrite the `themes/App` folder in your app with the contents of
    `themes/App` from this repository;

2. To use frontpage as a **separate module**:

    a) Copy the directory `Bonfire2Home` from this repository's `App/Modules` to
    `app/Modules` directory of your project (or another directory, if the
    $appModules points to another one in your installation).

    b) Check that your `app/Config/Bonfire.php` file includes this location of
    the Modules (you will have to uncomment the
    `'App\Modules' => APPPATH . 'Modules'` line):

    ```php
    public $appModules = [
        'App\Modules' => APPPATH . 'Modules',
    ];
    ```

3. **Alternatively**, to use the code in `Bonfire2Home` as **start code for your
    own site**:

    a) do a search/replace in the code of `Bonfire2Home` module, replacing every
    occurance of substring `App\Modules\Bonfire2Home` with `App`;

    b) copy individual files/directories from `Bonfire2Home` to their
    corresponding places in the main structure of your `app` folder; for example:

    - contents of `Cells` to `app/Cells`
    - contents of `Controllers` to `app/Controllers`
    - etc.

4. Edit your `app/Config/Routes.php` file to point to the new home page:

    ```php
    // comment out the original:
    // $routes->get('/', 'Home::index');
    $routes->get('/', '\App\Modules\Bonfire2Home\Controllers\Bonfire2Home::index');
    // OR, IF YOU CHOSE NO. 3 ABOVE, USE THIS:
    // $routes->get('/', '\App\Controllers\Bonfire2Home::index');
    ```

5. Copy file `bonfire2_for_ci4.svg` to your `public` folder (besides `index.php`)

6. You may want to check out the `Pages` admin module that I built for Bonfire
    2; this project uses the `Pages` module content if it finds the module
    installed. But it is optional.

## Updating

There is no automatic updating for this project, as it is meant as an example
of what could be done only. However, if you see anyting new in [changelog](CHANGELOG.md),
you can do manual corresponding changes to your project.
