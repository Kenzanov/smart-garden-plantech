---
name: smart-garden-scroll-hero-analysis
description: Analysis of Smart Garden project for scroll-triggered video hero integration
metadata:
  type: project
---

# Smart Garden — Scroll-Triggered Video Hero Integration Analysis

## Project Overview

**Tech Stack:** HTML, CSS, Vanilla JavaScript, Three.js (background visualization)
**Page Structure:** Header/nav, hero, intro, capabilities, steps, showcase, FAQ, CTA, footer
**Three.js:** Canvas at z-index 0 with pointer-events none — UI content above it
**Design Tokens:** Brand green `#1B4D3E`, terracotta `#F4A261`, neutral palette, Fraunces/Geist fonts
**Responsive Breakpoints:** 640px, 768px, 1024px (mobile-first)
**Page Data:** Injected via `<script data-page="app" type="application/json">` (window.__PAGE_DATA__)

## Reference Component Analysis: scroll-triggered-video-hero.tsx

**Core Features:**
1. **Sticky fullscreen/video background** — fixed/sticky video that scrolls with page
2. **Scroll-triggered chapter transitions** — scenes change as user scrolls
3. **Animated text reveal** — professional fade/slide reveals synced with scroll
4. **Progress indicator** — shows scroll position/chapter progress
5. **Cinematic overlay** — keeps text readable over video content
6. **Smooth scene transitions** — crossfade or slide between chapters
7. **Storytelling based on scroll** — narrative unfolds as user scrolls
8. **Responsive** — works desktop, tablet, mobile
9. **Prefers-reduced-motion support** — disables or simplifies animations
10. **No scroll hijacking** — normal scroll behavior preserved

## Current Smart Garden Hero Section

**Structure (from index.html + page data):**
- Hero tag: "Sistem Monitoring & Otomasi Tanaman Cerdas"
- Hero title: "SMART GARDEN"
- Hero subtitle: Platform description
- Intro statements (5 points about gateway/edge AI/offline)
- CTA button: "Uji langsung respons Edge AI multi-zone..."
- Hero background image: `assets/images/hero-garden.jpg` (currently 0 bytes — placeholder)
- Three.js canvas behind content

**CSS (from styles.css):**
- `.hero` — min-height 100vh, position relative
- `.hero-bg` — z-index -1, image/gradient background
- `.hero-threejs` — Three.js container
- `.hero-content` — max-width 72rem, z-index var(--z-hero-content) 10
- `.hero-tag`, `.hero-title` (Fraunces clamp), `.hero-subtitle`
- `.hero-buttons` — flex wrap, CTA buttons
- `.hero-stats` — flex wrap responsive

## Compatible Sections for Integration

### Option A: Hero Section (Primary Recommendation)

**Why:** Already the first viewport, natural entry point, contains all key messaging
**Visual:** Replace static hero-bg image with cinematic video/background
**Chapters:** 3–4 chapters telling Smart Garden story:
  1. **Gateway & Architecture** — 1 Gateway, 1-8 Zone sensors
  2. **Edge AI & Offline Grow** — Works without internet
  3. **Plant Health & Watchdog** — Hardware monitoring + WhatsApp alerts
  4. **Cloud AI & Predictive** — AI prediction + human gate

**Integration Points:**
- Keep existing Three.js canvas below (z-index 0)
- Hero content stays above with proper z-index
- Video/scene behind content, text reveals over appropriate video frames
- Progress indicator at top or bottom
- Overlay ensures text readability

**File Changes Needed:**
- `assets/css/styles.css` — Add hero video/background styles, overlay, progress indicator
- `assets/js/app.js` — Add scroll-trigger logic, chapter management, reduced-motion support
- `index.html` — Add video element or replace hero-bg, possibly adjust script data-page

### Option B: Capabilities Section

**Why:** Each capability could be a "chapter" showing different Smart Garden features
**Visual:** Video background showing gateway/sensors/plants in action
**Chapters:** 4 capability cards become 4 scroll chapters

**Less Ideal Because:** Would disrupt the existing grid layout and may compete with Three.js garden visualization

### Option C: Dedicated Section After Hero

**Why:** Add a new section specifically for the cinematic experience
**Visual:** Full-width section with video background
**Chapters:** 4–5 chapters of Smart Garden story

**Less Ideal Because:** User said "Jangan menghapus section atau fitur existing" and "Jangan redesign seluruh website"

## Recommended Approach: Option A — Integrate into Hero Section

**Rationale:**
1. Minimal disruption to existing structure
2. Hero is already the focal point
3. All key messaging is already there to build upon
4. Three.js already exists behind — video can coexist
5. Mobile-responsive considerations already in place

## Implementation Plan

### Visual Design

**Video/Background:**
- Use existing `assets/images/hero-garden.jpg` as fallback static image
- If video available, use `<video>` element with mp4/WebM
- Sticky positioning that covers full viewport
- Cinematic overlay (dark gradient) to keep text readable

**Chapter Structure (3 chapters):**
1. **Chapter 1: Arsitektur Cerdas** — Gateway + sensors (first third of scroll)
2. **Chapter 2: AI & Offline** — Edge AI works without internet (middle third)
3. **Chapter 3: Hasil & Manfaat** — Cloud AI, WhatsApp, ekonomi (last third)

**Text Reveal Animation:**
- Use GSAP (already loaded: `https://cdn.jsdelivr.net/npm/gsap@3.12.2/+esm`)
- Fade-in/slide-in synced with scroll progress markers
- Each chapter's headline reveals when that chapter becomes active

**Progress Indicator:**
- Thin bar at top of viewport showing scroll progress
- Chapter markers/dots indicating which chapter is active
- Updates as user scrolls

**Overlay:**
- Dark gradient from top/bottom of video to keep hero-text readable
- `linear-gradient(to bottom, rgba(0,0,0,0.6), transparent)`
- Respects light/dark theme via `[data-theme="dark"]`

### Technical Implementation (Vanilla JS, no React)

**Core Logic:**
1. **Scroll progress calculation:** `scrollY / (docHeight - viewportHeight)` × 100%
2. **Chapter activation:** When scroll progress passes threshold, trigger chapter
3. **Text reveal:** GSAP timeline triggered by scroll progress milestones
4. **Progress indicator:** `position: fixed; top: 0; width: 0%; height: 3px; background: var(--brand)` animated via CSS/JS
5. **Overlay:** CSS `::before`/ `::after` on hero-video element

**Key Constraints to Honor:**
- ✅ No React, TypeScript, Tailwind, shadcn
- ✅ No new library installations beyond GSAP (already loaded)
- ✅ Don't cover navbar/navigation
- ✅ Pointer-events careful on overlay
- ✅ No scroll hijacking — normal browser scroll preserved
- ✅ prefers-reduced-motion support
- ✅ Maintain existing visual identity (colors, fonts, layout)
- ✅ Don't modify Three.js unless necessary

### File Change Summary

| File | Changes |
|------|---------|
| `assets/css/styles.css` | Add hero video/background styles, overlay, progress bar, reduced-motion media queries |
| `assets/js/app.js` | Add scroll progress calculation, chapter management, GSAP timeline, reduced-motion check |
| `index.html` | May add `<video>` element in hero, adjust data-page if needed (minimal changes) |

### Potential Conflicts & Mitigations

| Conflict | Mitigation |
|----------|-----------|
| Three.js canvas z-index | Three.js at z-index 0, hero content at z-index 10 — video stays behind content |
| pointer-events on canvas | Video/overlay has its own pointer-events; canvas already has pointer-events none |
| GSAP conflicts with Three.js | GSAP already loaded; use independently — tween scroll progress, not Three.js properties directly |
| Reduced motion | Add `prefers-reduced-motion: reduce` media query — disable animation timeline, show content instantly, simplify progress indicator |
| Mobile scroll behavior | Use `touch-action: manipulation` on body to reduce 300ms delay; ensure video doesn't block scroll |
| Image/video assets are 0 bytes | Use as fallback static CSS background; user may provide actual media later |

### Next Steps (Waiting for Approval)

**STEP 1 — ANALYSIS (COMPLETE):** As documented above

**STEP 2 — RENCANA (TO BE APPROVED):** Present the plan to user for which section, chapter structure, and visual approach

**After Approval (STEP 3-5):**
- Implement minimal, isolated changes
- Verify desktop/mobile/navbar/navigation
- Test prefers-reduced-motion
- Report findings

---
*Analysis complete. Ready for user approval of implementation plan.*