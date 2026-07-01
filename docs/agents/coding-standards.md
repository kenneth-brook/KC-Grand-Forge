# Coding Standards

## PHP

- Use readable procedural PHP for V1 unless complexity demands a small class.
- Escape all output with `e()` from `app/lib/helpers.php`.
- Keep page templates light.
- Store reusable content in `app/data/`.
- Prefer `require` over autoloading until dependencies justify Composer.
- Do not call external APIs from page templates.

## CSS

- Use CSS custom properties for colors, spacing, radii, and shadows.
- Keep the brand palette centralized in `:root`.
- Use mobile-first layout rules.
- Prefer reusable classes: `.section`, `.container`, `.grid`, `.card`, `.eyebrow`, `.btn`.
- Keep orange as an accent. Do not flood the layout with ember.

## JavaScript

- Vanilla JavaScript only.
- Use progressive enhancement.
- If JS fails, the page should remain usable.
- Avoid animation that blocks reading.
- Respect `prefers-reduced-motion`.

## Accessibility

- Use semantic HTML.
- Maintain keyboard navigation.
- Keep visible focus styles.
- Use alt text for meaningful images.
- Do not rely on color alone.

## Performance

- Avoid heavy libraries.
- Lazy-load non-critical images.
- Keep CSS and JS lean.
- Do not introduce large image files without compression.
