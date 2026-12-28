---
id: 54a7ec2e-9b00-4f88-a87f-b00fc835d2df
title: Globals
summary: Site-wide values kept in a YAML file and read with globals('site').
seo_title: Globals demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/globals/
docs_label: Globals documentation
tags: [globals, content]
featured: true
---
Globals are site-wide values that are not entries. They live in `content/globals/site.yaml` and are described by the optional blueprint `resources/blueprints/globals/site.yaml`, which gives each value a field type and gives the set an admin form.

## Where the demo uses them

- `themes/App/master.php` renders `globals('site')->field('footer_text')` in the footer.
- The `/blog` route reads `globals('site')->field('posts_per_page', 10)` to pass the number of posts per page to `paginate()`.
- The `name` value is available to any template; the demo header shows only the logo and navigation.

Values are cast by the type in the blueprint: an `integer` comes back as an `int`, a `toggle` as a `bool`, and a `date` as text. A missing or empty value returns the default you pass to `field()`.

```php
$site = globals('site');

$site->field('name');             // 'Bonfire2 Content Demo'
$site->field('posts_per_page');   // 10, an int
$site->field('missing', 'none');  // 'none'
```

The admin item appears under **Content → Site** for users with `content.edit`, at `/admin/site-values/site`. Saving writes the YAML file and changes show on the next request, without a reindex. Globals have no route and no URL of their own.

See [Creating a set](https://lonnieezell.github.io/Bonfire2/content/globals/#creating-a-set), [Reading a value](https://lonnieezell.github.io/Bonfire2/content/globals/#reading-a-value) and [Editing in the admin](https://lonnieezell.github.io/Bonfire2/content/globals/#editing-in-the-admin).
