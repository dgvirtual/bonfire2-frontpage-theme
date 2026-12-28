---
id: 0f911937-9343-4a08-9a83-ace9bd6dbc76
title: Components in Markdown
summary: A grandchild page that shows the theme's View Components working inside Markdown.
seo_title: Components in Markdown demo
docs_url: https://lonnieezell.github.io/Bonfire2/building_sites/components/
docs_label: View Components documentation
tags: [components, markdown]
featured: false
---
This page is a child of [Markdown and components](/content/markdown) and a grandchild of [Content demo](/content), three levels deep in the `pages` tree — the maximum set by `max_depth: 3`.

Components are discovered by their view or class in `themes/App/Components`. The frontpage theme already had `x-content-card`, `x-button` and `x-sidebar-card`; the Content demo adds `themes/App/Components/callout.php` so Markdown can use `<x-callout>`.

```markdown
<x-callout type="warning" title="Watch the blank lines">

This text becomes a paragraph inside the callout.

</x-callout>
```

<x-callout type="warning" title="Watch the blank lines">

This text becomes a paragraph inside the callout because a blank line follows the opening tag. Without that blank line, CommonMark leaves the Markdown inside a raw HTML block unconverted.

</x-callout>

A component that doesn't exist throws a `RuntimeException` naming it in development and testing; in production it is logged and the tag is removed, along with anything between a pair of tags. The component's own template output is not filtered, like the rest of the entry body.

See [Components in Markdown](https://lonnieezell.github.io/Bonfire2/content/markdown/#components-in-markdown), [Components that wrap Markdown](https://lonnieezell.github.io/Bonfire2/content/markdown/#components-that-wrap-markdown) and [View Components](https://lonnieezell.github.io/Bonfire2/building_sites/components/).
