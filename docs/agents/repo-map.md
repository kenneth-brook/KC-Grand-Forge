# Repository Map

```text
KC-Grand-Forge/
├── AGENTS.md
├── README.md
├── CONTRIBUTING.md
├── CHANGELOG.md
├── index.php
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/main.css
│       ├── js/main.js
│       └── img/
├── app/
│   ├── config/site.php
│   ├── data/navigation.php
│   ├── data/services.php
│   ├── data/products.php
│   ├── lib/helpers.php
│   ├── partials/head.php
│   ├── partials/header.php
│   ├── partials/footer.php
│   ├── partials/cta-band.php
│   └── pages/
│       ├── home.php
│       ├── services.php
│       ├── service-managed-care.php
│       ├── service-site-correction.php
│       ├── service-shopify-components.php
│       ├── service-custom-web-apps.php
│       ├── products.php
│       ├── product-civic-anvil.php
│       ├── field-notes.php
│       ├── about.php
│       ├── process.php
│       ├── contact.php
│       └── 404.php
├── docs/
│   ├── agents/
│   ├── brand/
│   ├── architecture/
│   ├── content/
│   └── operations/
├── storage/
│   ├── logs/
│   └── cache/
└── scripts/
```

## Routing

`public/index.php` is the front controller. It maps clean paths to page templates.

The root `index.php` forwards to `public/index.php` for hosts that do not point the web root directly at `public/`.

## Assets

All browser-visible assets belong in `public/assets/`.

## App files

All PHP data, helper, partial, and page files belong in `app/`.
