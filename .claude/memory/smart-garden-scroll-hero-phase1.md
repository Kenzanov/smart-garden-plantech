# Smart Garden — Scroll-Triggered Video Hero Phase 1: index.html

## Changes Made

**index.html** — Added GSAP and ScrollTrigger CDN scripts before the main module:

```html
<!-- GSAP and ScrollTrigger for scroll-triggered hero -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
```

These scripts are placed before `<script type="module" src="assets/js/app.js"></script>` (line 59) so ScrollTrigger is registered before the `initHeroScrollTrigger()` function runs in `app.js`.

## What Is Already Implemented (Phase 2+)

The hero-scroll structure, chapter divs, videos, progress bar, chapter indicators, and overlay are all **rendered by the `renderHero()` function** in `assets/js/app.js` (lines 680–768). This function:

1. Creates `.hero` section with `.hero-bg`, `.hero-threejs`, `.hero-content`, `.hero-scroll > .hero-sticky` containing 3 `.chapter` divs
2. Each chapter has a `<video>` element (muted, loop, playsinline, preload="metadata") with source `assets/videos/chapter-N.mp4` and poster `assets/images/garden-poster.jpg`
3. Chapter content includes `.chapter-label` ("Chapter 0N"), `.chapter-title`, and `.chapter-desc`
4. Adds `.hero-progress-bar` (initially `.empty`) and `.hero-chapter-indicator` with 3 `.chapter-dot`s and `.chapter-label` ("Chapter 01")
5. Adds `.hero-chapter-overlay` for cinematic dark gradient
6. Calls `initHeroScrollTrigger()` after rendering if GSAP and progress bar exist

The existing hero content (tag "Sistem Monitoring & Otomasi Tanaman Cerdas", title "SMART GARDEN", subtitle, CTA buttons) remains as the intro inside `.hero-content` **before** chapter 01 activates on scroll.

## Files Modified

- `/home/fsociety/project-uts-s5/index.html` — Added GSAP 3.12.2 and ScrollTrigger CDN scripts (2 new script tags)
- `/home/fsociety/project-uts-s5/assets/js/app.js` — `renderHero()` already contains the full chapter structure (was implemented in prior turn)
- `/home/fsociety/project-uts-s5/assets/css/styles.css` — Hero section styles already present (z-index variables, .hero-scroll, .hero-sticky, video rules, progress bar, chapter indicators, overlay, reduced-motion media query)
- `/home/fsociety/project-uts-s5/assets/videos/` — Directory created (empty, awaiting video files)

## Verification

- GSAP 3.12.2 CDN ✅ (index.html lines 52-53)
- ScrollTrigger plugin ✅ (index.html line 53)
- 3 Indonesian chapters with correct labels/descriptions ✅ (app.js renderHero)
- "SMART GARDEN" title, tag, CTA preserved as intro ✅ (app.js renderHero)
- Three.js canvas (#three-canvas) untouched ✅ (index.html)
- No data-page JSON changes ✅ (index.html unchanged aside from script tags)