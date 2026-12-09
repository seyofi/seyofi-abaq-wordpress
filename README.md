# ABAQ (عَبَق): WordPress concept theme for a women's perfume store

A **concept** theme by Seyofi Intelligent Core. It shows how a Saudi women's perfume shop can look and work on WordPress: an interactive 3D bottle on the home page, products you edit in the dashboard, a scent-family filter, quick view, a three-question guide and a shopping bag. Arabic, right to left.

- **Preview (static):** https://seyofi.github.io/seyofi-abaq-wordpress/
- **Try the dashboard (WordPress Playground, runs in your browser):** https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/seyofi/seyofi-abaq-wordpress/main/dev/playground.json

> This is a demonstration. "ABAQ" is not a real shop, the perfumes and prices are invented, **no payment is processed and no order is stored**: the bag ends in a message preview. A real store needs a payment gateway or WooCommerce, connected at delivery with the owner's own credentials.
>
> **All photographs are AI-generated** (Google Gemini image model) for demonstration; they show no real product or person. The 3D bottle is drawn live in WebGL by the theme's own code: glass with refraction and a gold faceted cap, and a liquid that sloshes like a damped spring when the bottle is turned (scroll or pointer).

## What is inside

| Part | What it does |
|------|--------------|
| `plugin/abaq-core` | Registers the **العطور** product type, the **عائلات الرائحة** taxonomy and the product fields (three prices, three note layers, tags, colours). |
| `theme/abaq` | The templates: home (3D hero, shop, story, guide, info), shop archive, product page, 404. Texts and the free-shipping threshold are edited under المظهر ← تخصيص ← نصوص المتجر. |
| `dev/` | `serve.mjs` (local WordPress through the Playground CLI), `seed.php` (the eight demonstration perfumes), `build-demo.mjs` (the static preview in `docs/`), `playground.json` (the browser demo). |
| `tools/build-images.cjs` | Crops the generated bottle rows into the eight product photos. |

Accessibility and quality: keyboard-operable bag, quick view and filter; visible focus; reduced-motion respected (the 3D scene draws one still frame); a no-WebGL fallback; no external requests (fonts and scripts are bundled).

## Run it locally

```
node dev/serve.mjs          # WordPress at http://127.0.0.1:4341 (needs @wp-playground/cli)
node dev/build-demo.mjs     # rebuild docs/ from the running site
```

## Licence

Split licence, see `LICENSE`: PHP is GPL-2.0-or-later (as WordPress requires); design, CSS, JavaScript, images and text are **All Rights Reserved**. Font licences: `THIRD_PARTY_LICENSES.md`.

© 2026 Seyofi Intelligent Core
