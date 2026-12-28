---
id: 651ddb62-ac6c-438e-b4cd-4244ddb6c0b2
title: Markdown and components
summary: Bodies are rendered with CommonMark and can expand View Components such as <x-callout>.
seo_title: Markdown and components demo
docs_url: https://lonnieezell.github.io/Bonfire2/content/markdown/
docs_label: Markdown and components documentation
tags: [markdown, content]
featured: true
---
`$entry->content()` turns this page's Markdown body into HTML. It uses GitHub Flavored Markdown, so tables, task lists and fenced code work, and then it expands any `<x-…>` View Components written in the body.

<x-callout type="tip" title="A component in Markdown">

This callout was written in the body as a paired `<x-callout>` tag. Markdown inside it is converted only when a blank line separates it from the tags, as the CommonMark rule for raw HTML requires.

</x-callout>

The same conversion is available for any Markdown string: `content_markdown($text)` is used by the `text` block partial in `app/Views/blocks/text.php`, so a block's Markdown field gets the same treatment as an entry body. Pass `components: false` to `content()` or `content_markdown()` to leave component tags as written.

Raw HTML passes through except for the tags GitHub disallows (such as `<script>` and `<style>`), and links to `javascript:` are dropped.

See [Markdown and components](https://lonnieezell.github.io/Bonfire2/content/markdown/), [Components in Markdown](https://lonnieezell.github.io/Bonfire2/content/markdown/#components-in-markdown) and [Components this page can use](/content/markdown/components).
