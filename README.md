# KC-Grand-Forge

Kennetic Concepts public website.

This repo is the company site for Kennetic Concepts: services, proof-of-capability, field notes, product teasers, and the shuttle path to Civic Anvil.

> We don't write software. We forge solutions.

## Site role

KenneticConcepts.com is the parent brand and service shop.

It should sell trust, capability, practical delivery, and ongoing support. Civic Anvil is mentioned as the flagship proof object, but the full showroom belongs on CivicAnvil.com.

## Stack

- PHP front controller
- Vanilla JavaScript for enhanced UI
- CSS custom properties and reusable sections
- No framework required
- Designed to run on shared hosting first, VPS later

## Local quick start

```bash
php -S localhost:8080 -t public
```

Then open:

```text
http://localhost:8080
```

## Repository map

```text
public/                 Web root
  index.php             Front controller
  .htaccess             Apache routing for shared hosting
  assets/css/           Styles
  assets/js/            Vanilla JS modules
  assets/img/           Images and exported brand assets

app/                    PHP application files outside web root
  config/               Site config
  data/                 Structured content arrays
  lib/                  Small helper functions
  pages/                Page templates
  partials/             Header, footer, layout sections

docs/                   Source docs and agent guidance
  agents/               AI/human contributor rules
  brand/                Mission, voice, identity, messaging
  architecture/         Technical structure and deployment notes
  content/              Content rules and page planning
  operations/           Hosting, maintenance, sales, contractor notes
```

## Agent starting point

Read these first:

1. `AGENTS.md`
2. `docs/agents/AGENT-START-HERE.md`
3. `docs/agents/repo-map.md`
4. `docs/brand/brand-source.md`
5. `docs/content/site-map.md`

## Current priority

Build the Kennetic Concepts V1 site:

- Home
- Services
- Managed Website Care
- Site Correction
- Shopify Components
- Custom Web Apps
- Civic Anvil teaser
- Field Notes placeholder
- About
- Contact

Do not turn this into the Civic Anvil showroom. Kennetic points toward Civic Anvil, proves capability, and sells the broader service spectrum.
