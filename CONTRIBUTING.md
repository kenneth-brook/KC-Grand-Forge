# Contributing

KC-Grand-Forge is a brand-sensitive site. Contributions must preserve Kennetic's visual system, voice, and service/product split.

## Rules

1. Read `AGENTS.md` before making changes.
2. Keep changes small and reviewable.
3. Update docs when structure, content rules, or messaging changes.
4. Do not replace the Kennetic logo direction or segmented E treatment without explicit approval.
5. Do not turn KenneticConcepts.com into CivicAnvil.com.
6. Run PHP syntax checks before opening a pull request:

```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
```

## Branch names

Use clear branch names:

```text
feature/home-hero
feature/service-pages
content/field-notes-seed
fix/mobile-nav
```

## Pull request checklist

- [ ] Page renders without PHP errors.
- [ ] Mobile layout checked.
- [ ] No broken navigation links.
- [ ] Metadata added for new pages.
- [ ] Brand voice matches docs.
- [ ] Docs updated if behavior or structure changed.
