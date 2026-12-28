---
id: e2ca1c42-3285-40ed-8eed-64e40832c7fc
title: Blocks and blueprints
summary: A showcase page built from a blueprint with a blocks field, block types and a list field.
seo_title: Blocks demo — Bonfire2 Content
docs_url: https://lonnieezell.github.io/Bonfire2/content/blocks/
docs_label: Blocks documentation
tags: [blocks, content]
featured: true
blueprint: showcase
sections:
  - type: hero
    heading: Blocks turn front matter into page sections
    lead: This page uses the showcase blueprint, whose sections field holds an ordered list of blocks. Each block type is a blueprint file and a view partial.
    button_label: Read the blocks docs
    button_url: https://lonnieezell.github.io/Bonfire2/content/blocks/
    dark: true
  - type: text
    heading: How this page is built
    text: |
      The entry is `content/collections/pages/blocks.md` and its front matter sets `blueprint: showcase`. That blueprint adds a `sections` field of type `blocks`, allowing `hero`, `text`, `feature-grid`, `cta` and the built-in `fragment` type.

      The page template calls `$entry->renderBlocks('sections')`, which renders each block through its partial in `app/Views/blocks/<type>.php`. A block receives its values through `$block->field()`, cast by the block blueprint's field types.

      <x-callout type="tip" title="Lists inside blocks">

      The feature grid below stores its cards in a `list` field called `items`, edited as a list of cards in the admin.

      </x-callout>
  - type: feature-grid
    heading: What the blocks demo shows
    columns: 3
    items:
      - title: Block types are files
        text: '`resources/blueprints/blocks/hero.yaml` and the other files define each type''s fields and validation.'
        icon: fa-file-code
      - title: Partials render blocks
        text: '`app/Views/blocks/hero.php` renders the hero fields; `text.php` uses `content_markdown()` for its Markdown field.'
        icon: fa-puzzle-piece
      - title: The admin edits cards
        text: Open Content → Demo pages → Blocks and blueprints to add, reorder, duplicate or delete the cards below.
        icon: fa-layer-group
      - title: A list field is a repeater
        text: '`items` is a `list` field with `title`, `text` and `icon` sub-fields, validated on save.'
        icon: fa-list
      - title: Blocks are searchable
        text: '`content()->search()` searches the strings inside blocks as plain text, so "feature grid" finds this page.'
        icon: fa-magnifying-glass
      - title: Missing partials fail loudly
        text: In development a missing partial throws an error naming the expected file; in production it is logged and the block renders nothing.
        icon: fa-triangle-exclamation
  - type: cta
    heading: Try editing the blocks
    text: Open this page in the admin and drag the cards to change their order. Saving writes the front matter back to the Markdown file.
    label: Blocks reference
    url: https://lonnieezell.github.io/Bonfire2/content/blocks/
    style: primary
  - type: fragment
    fragment: [a5303ed3-c2d2-4323-970f-0b7fc9c2a382]
---
The body of this page is ordinary Markdown rendered with `$entry->content()`. The blocks in the `sections` field are rendered after it by `content/page.php`; both live in the same entry file.

See [Blocks](https://lonnieezell.github.io/Bonfire2/content/blocks/), [The blocks field](https://lonnieezell.github.io/Bonfire2/content/field_types/#blocks) and [Editing blocks](https://lonnieezell.github.io/Bonfire2/content/admin/#editing-blocks).
