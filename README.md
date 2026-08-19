# AhmadRaza

Static marketing site for **Perfume Studio**, built with Bootstrap 5.

## Run locally

```bash
cd "Perfume website"
python3 -m http.server 8000
# open http://localhost:8000
```

The page must be served over HTTP (not opened as a `file://` path) so that the
Bootstrap CDN assets and the hero slider images load correctly.

## Layout

- `Perfume website/index.html` — the single page (hero, about, services, top sellers, contact)
- `Perfume website/style.css` — navbar/hero/card styling and the hero cross-fade layer
- `Perfume website/javascript.js` — navbar scroll state, hero slider, contact form validation
- `Perfume website/pic*.jpg` — hero and product imagery

The contact form is client-side only: it validates input and shows a notice, but
there is no mail backend yet.
