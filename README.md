# rupiya.app Marketing Site (Hackathon Edition)

Clean, multi-page marketing site for rupiya.app – a tech-first agritech company enabling residue-free farming, carbon credits, and future financial inclusivity. Built with plain PHP, Bootstrap 5, and vanilla JavaScript so it runs perfectly on XAMPP (Apache + PHP 8).

## Problem Statement Mapping

| Requirement | Implementation |
| --- | --- |
| Residue-free farming explanation | `public/residue-farming.php` + Home summary cards |
| Carbon credit narrative & ₹800 CTA | `public/carbon-credits.php` + Home highlight |
| Financial inclusivity roadmap | `public/financial-inclusivity.php` |
| Audience-specific journeys | `public/farmers.php`, `public/fpos.php`, `public/buyers.php`, `public/investors.php` |
| Impact & tech story | `public/impact-technology.php` |
| Mission/About + Contact | `public/about.php`, `public/contact.php` |
| Shared components | `includes/components/*.php` + Bootstrap-based layout |

## Tech Stack

- PHP 8+ (plain includes, no heavy framework)
- Apache (XAMPP default config)
- Bootstrap 5 (CDN) + Bootstrap Icons
- Vanilla JavaScript (`public/assets/js/main.js`)

## UI/UX Enhancements

- **Scroll & motion:** `reveal-on-scroll` classes paired with IntersectionObserver create smooth fade/scale animations; hero imagery gains a pointer-aware parallax effect (`data-parallax`), all respecting `prefers-reduced-motion`.
- **Interactive insight panel:** Home audience selector updates copy, metrics, and imagery in-place using lightweight data attributes—ideal for hackathon storytelling.
- **Rich media layout:** `media-card`, trimmed `image-collage` (4 responsive tiles), and `icon-tile` blocks introduce visuals while keeping payload low (~4 CDN images per section).
- **Sticky dual-line header:** Announcement bar + compact navbar with CTA buttons mimic the production site while improving mobile alignment and download access.
- **Reusable tokens:** CSS custom properties (`--rupiya-*`) govern gradients, shadows, and floating badges for consistent theming across pages.
- **Micro-interactions:** Buttons, cards, and timeline elements get hover/press states plus floating badges/mini-metrics to highlight KPIs without heavy text blocks.
- **Inspiration sync:** Bilingual hero eyebrow + digital wallet messaging mirror the live rupiya.app product site so hackathon judges see parity with the real brand.

## Brand Inspiration

- Taglines such as “किसान की हर ज़रूरत का डिजिटल साथी” and the Smart Farming / Carbon Credit / Digital Wallet triad mirror the structure of the production site ([rupiya.app](https://rupiya.app/)). Use this repo as a lightweight marketing twin while the actual app continues to serve farmers and fintech users.

## Project Structure

```
/
├─ includes/
│  ├─ config.php          # Base URL + contact constants + asset helper
│  ├─ header.php          # <head> + Bootstrap + fonts
│  ├─ navbar.php          # Global navigation with active state
│  ├─ footer.php          # Footer + scripts
│  └─ components/         # Reusable sections (hero, stats, timeline, etc.)
├─ public/
│  ├─ index.php           # Home
│  ├─ residue-farming.php
│  ├─ carbon-credits.php
│  ├─ financial-inclusivity.php
│  ├─ farmers.php / fpos.php / buyers.php / investors.php
│  ├─ impact-technology.php
│  ├─ about.php / contact.php
│  └─ assets/
│     ├─ css/main.css     # Core styling + theming
│     ├─ js/main.js       # Minor interactivity
│     └─ img/...          # Placeholder folders for future media
└─ README.md
```

## Running on XAMPP

1. Copy the project folder (e.g., `rupiya-app`) into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (macOS).
2. Start Apache via XAMPP Control Panel.
3. Visit `http://localhost/rupiya-app/public/`.
4. (Optional) Update `includes/config.php` → `BASE_URL` if your folder name differs.

_No database required. Contact form currently simulates submission—add SMTP/API integration later._

## Features & Pages

- `index.php` – Hero, impact stats, core solution tiles, compact collage, interactive audience insight panel, process overview.
- `residue-farming.php` – Soil testing, AI monitoring, inputs, insurance, buy-back + visual evidence strip.
- `carbon-credits.php` – Farmer-friendly + technical carbon credit narrative, Carboneg partnership, MRV gallery.
- `financial-inclusivity.php` – Timeline/roadmap for recharge, digital gold, insurance, credit access.
- Audience pages – Deep dives for Farmers, FPOs, Buyers, Investors with new media panels.
- `impact-technology.php` – Satellite + AI + agronomist story, dashboard placeholders.
- `about.php` – Mission, vision, values, culture imagery.
- `contact.php` – Form with PHP handling (placeholder), contact details, and office/field visuals.

### Visual Asset Notes

- All `<img>` tags point to compressed Unsplash URLs (documented via comments) so you can drop licensed/local files into `public/assets/img/` without touching layout code.
- `media-card`, `image-collage`, and `interactive-panel` components automatically handle aspect ratios, overlays, and animations for any replacement images or videos.

## Hackathon Documentation Support

Use this repo to build:

1. **Approach document** – Walk juries through Home → Residue-free → Carbon Credits → Financial Inclusivity.
2. **Pitch deck outline** – Problem → Rupiya solution → Technology stack → Impact metrics → Scale roadmap → Ask.
3. **Future documentation** – Plug actual metrics, partner logos, MRV screenshots, and investor updates into the existing sections.

Storyline suggestion:

> Problem (unsafe residue + low income) → Solution (Rupiya platform) → Technology (satellite + AI + agronomists) → Impact (farmers, buyers, climate) → Scale (financial inclusivity, global expansion).

## Future Enhancements

- Multi-language support (English + local languages).
- Authenticated dashboards per audience with live metrics.
- Real-time carbon credit calculator + registry integration.
- APIs for payments, insurance, logistics, and parametric claim triggers.
- CMS for rapid content edits by non-engineering teams.

