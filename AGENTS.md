# AGENTS.md

Primary guidance for AI agents and human contributors working in KC-Grand-Forge.

## Product boundary

KenneticConcepts.com is the company/service site.

CivicAnvil.com is the product showroom.

Kennetic may mention Civic Anvil as proof of capability and a flagship product, but Kennetic must not become the full Civic Anvil product documentation or demo hub.

## Brand truth

Kennetic Concepts builds practical software systems, managed web solutions, custom components, and flagship civic/community products.

Core tagline:

> We don't write software. We forge solutions.

Preferred tone:

- confident
- direct
- practical
- technical but readable
- forged/industrial imagery used with restraint
- no generic agency fluff
- no empty enterprise language

## Visual rules

Preserve:

- dark forge-inspired design system
- charcoal/black backgrounds
- steel/silver typography and accents
- ember orange as spark/accent
- segmented E treatment in Kennetic wordmark
- logo mark direction: K + anvil + spark
- rounded corners where the UI calls for cards/buttons

Avoid:

- medieval fantasy blacksmith visuals
- cartoon flames
- overdone sparks everywhere
- cheap cyberpunk clutter
- random new colors
- logo drift

## Build rules

- PHP backed site.
- Vanilla JavaScript for enhanced UI.
- No frontend framework unless explicitly approved.
- Keep PHP simple, readable, and shared-hosting friendly.
- Prefer reusable partials and data arrays over copied page sections.
- Keep public assets inside `public/`.
- Keep app logic outside `public/`.
- No secrets in repo.

## Content rules

Kennetic content should focus on:

- site correction and rescue
- managed website care
- custom web applications
- custom Shopify components
- automation and integrations
- contract systems support
- flagship products such as Civic Anvil, FlipForge, ForgePress

Civic Anvil mentions should act as a shuttle:

> Civic Anvil is the big shiny proof that your site problems do not scare us.

## Definition of done

A change is done when:

- the page works locally
- mobile layout is acceptable
- metadata exists
- navigation is not broken
- content follows brand voice
- accessibility basics are considered
- docs are updated when structure or rules change
- PHP syntax checks pass

## First files to read

1. `docs/agents/AGENT-START-HERE.md`
2. `docs/agents/repo-map.md`
3. `docs/brand/brand-source.md`
4. `docs/content/site-map.md`
5. `docs/architecture/php-site-architecture.md`
