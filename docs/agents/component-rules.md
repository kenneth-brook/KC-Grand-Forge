# Component Rules

## Reusable PHP partials

Use partials for repeated UI sections:

- header
- footer
- CTA bands
- service cards
- product teaser cards
- metadata/head

## Reusable CSS patterns

Use consistent classes:

```text
.container
.section
.grid
.card
.eyebrow
.btn
.btn--primary
.btn--ghost
.panel
.split
```

## JavaScript components

Vanilla JS enhancements may include:

- mobile navigation toggle
- scroll reveal classes
- animated sparks/cursor glints
- FAQ accordions
- form validation helpers
- copy-to-clipboard

All JS must degrade gracefully.

## Content source

For repeated content, prefer data files:

- `app/data/services.php`
- `app/data/products.php`
- `app/data/navigation.php`

Do not paste the same card content across several page templates.
