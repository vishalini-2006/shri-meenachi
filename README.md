# Shri Kamachi — Catering & Call Taxi

Premium static website (React + Vite + React Router) for **Shri Kamachi**,
a dual-service brand offering event catering and a 24/7 call taxi service.

## Run it locally

```bash
npm install
npm run dev
```

Then open the local URL Vite prints (usually http://localhost:5173).

## Build for production

```bash
npm run build
```

This outputs a static, deployable site to the `dist/` folder — upload
that folder's contents to any static host (Netlify, Vercel, cPanel,
GitHub Pages, etc).

## Structure

- `src/pages/` — Home, About, Services, Menu, Gallery, Blog, BlogPost, Contact,
  Privacy, Terms
- `src/components/` — Header, Footer, Marquee, HeroSlider, SmartImage,
  ServiceCard, Testimonials, GalleryGrid, BlogCard, ContactForm, FleetCard,
  MenuCategorySection, icons
- `src/data/content.js` — all site copy, menu items, fleet, testimonials,
  blog posts. Edit this file to update content without touching components.
- `src/index.css` — design tokens (colors, type, buttons)
- `src/styles.css` — component and page styles

## Images

Drop images manually into `src/public/images/` and reference them from
`src/data/content.js`:

- `slider/` — home hero slider (slide-1.jpg, slide-2.jpg, slide-3.jpg)
- `gallery/` — catering gallery (1.jpg … 9.jpg)
- `taxi/` — taxi gallery (taxi-1.jpg … taxi-3.jpg)
- `menu/` — menu category images (breakfast.jpg, lunch.jpg, counters.jpg, bags.jpg)
- `blog/` — blog post cover images (named by post slug)
- `logo.png`, `banner.png`

Missing images fall back to designed gradient/line-art panels automatically.

## Notes

- Contact form is front-end only (no backend) — wire up `ContactForm.jsx`
  to your email/API service of choice before going live.
- Two brand colorways are used deliberately: maroon/gold for catering,
  ink/teal for the taxi service.

