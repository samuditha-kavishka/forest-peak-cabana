---
name: Verdant Sanctuary
colors:
  surface: '#f9f9f9'
  surface-dim: '#dadada'
  surface-bright: '#f9f9f9'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f3f4'
  surface-container: '#eeeeee'
  surface-container-high: '#e8e8e8'
  surface-container-highest: '#e2e2e2'
  on-surface: '#1a1c1c'
  on-surface-variant: '#424843'
  inverse-surface: '#2f3131'
  inverse-on-surface: '#f0f1f1'
  outline: '#727973'
  outline-variant: '#c1c8c2'
  surface-tint: '#456553'
  primary: '#032517'
  on-primary: '#ffffff'
  primary-container: '#1b3b2b'
  on-primary-container: '#83a590'
  inverse-primary: '#abcfb8'
  secondary: '#615e57'
  on-secondary: '#ffffff'
  secondary-container: '#e7e2d9'
  on-secondary-container: '#67645d'
  tertiary: '#321903'
  on-tertiary: '#ffffff'
  tertiary-container: '#4b2e15'
  on-tertiary-container: '#bf9574'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#c7ebd4'
  primary-fixed-dim: '#abcfb8'
  on-primary-fixed: '#002113'
  on-primary-fixed-variant: '#2d4d3c'
  secondary-fixed: '#e7e2d9'
  secondary-fixed-dim: '#cbc6bd'
  on-secondary-fixed: '#1d1b16'
  on-secondary-fixed-variant: '#494640'
  tertiary-fixed: '#ffdcc3'
  tertiary-fixed-dim: '#ebbd9b'
  on-tertiary-fixed: '#2d1602'
  on-tertiary-fixed-variant: '#604025'
  background: '#f9f9f9'
  on-background: '#1a1c1c'
  surface-variant: '#e2e2e2'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 56px
    fontWeight: '500'
    lineHeight: 64px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 36px
    fontWeight: '500'
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 40px
    fontWeight: '500'
    lineHeight: 48px
    letterSpacing: -0.015em
  headline-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 28px
    fontWeight: '500'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Playfair Display
    fontSize: 28px
    fontWeight: '500'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Playfair Display
    fontSize: 22px
    fontWeight: '500'
    lineHeight: 30px
  title-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 26px
  title-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.06em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1.5rem
  margin: 1.5rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style

This design system embodies serene, modern luxury tailored for an upscale tropical cabana hotel and resort. It targets discerning travelers seeking restorative, nature-immersed hospitality—combining architectural warmth with effortless digital booking and discovery experiences. The emotional response should feel tranquil, grounded, and refined, evoking the sensation of stepping into a private shaded pavilion surrounded by lush foliage.

The aesthetic blends **Minimalism** with **Tactile / Organic Warmth**: generous whitespace, editorial typography, and restrained, earthy color blocking. Surfaces feel sun-warmed and calm rather than sterile, using soft roundedness and diffused ambient shadows to create a welcoming, unhurried rhythm.

## Colors

The palette is anchored in a light color mode that pairs crisp architectural white (`#FFFFFF`) with warm, sun-bleached beige (`#F5EFE6`) surfaces and deeper sand tones (`#E8DFD1`) for secondary containers.

- **Primary (`#1B3B2B` / `#142B20`):** Deep tropical dark green serves as the primary brand color, used for high-emphasis actions, primary navigation anchors, and editorial contrast.
- **Secondary (`#F5EFE6` / `#E8DFD1`):** Warm beige acts as the signature surface layer for alternating page sections, cabana cards, and tactile UI containers.
- **Tertiary (`#C89D7C` / `#A67C52`):** Soft earthy terracotta and sandstone provide subtle, organic accents for badges, active indicators, and secondary highlights.
- **Neutral (`#FFFFFF`):** Crisp white provides clean breathing room for primary canvases, modal overlays, and high-legibility content blocks.

Maintain at least a 4.5:1 contrast ratio for body text—use `#142B20` or `#1B3B2B` on light and beige surfaces, and `#FFFFFF` or `#F5EFE6` on deep green surfaces.

## Typography

The typographic hierarchy pairs **Playfair Display** for editorial headlines with **Plus Jakarta Sans** for body copy, booking controls, and micro-labels.

- **Headlines (`Playfair Display`):** High-contrast, graceful serifs lend a timeless, resort-editorial presence to hero titles, suite names, and section headers. Use medium weight (`500`) with slightly tightened letter spacing (`-0.015em` to `-0.02em`) at large scales.
- **Body & UI (`Plus Jakarta Sans`):** Clean, softly rounded geometric sans-serif proportions ensure effortless readability across amenity descriptions, pricing tables, and form inputs.
- **Mobile Scaling:** Display and large headline roles automatically step down to `display-lg-mobile` (`36px`) and `headline-lg-mobile` (`28px`) on viewports below `768px` to preserve comfortable line lengths and above-the-fold balance.

## Layout & Spacing

This design system uses a **12-column fluid grid** with generous outer margins and breathing room to mirror the spaciousness of an open-air resort.

- **Desktop (`>= 1024px`):** 12 columns, `24px` (`1.5rem`) gutters, and `48px`–`80px` outer canvas margins, capped at a `1440px` maximum content width.
- **Tablet (`768px – 1023px`):** 8 columns with `24px` gutters and `32px` outer margins. Multi-column cabana grids reflow from 3–4 columns down to 2 columns.
- **Mobile (`< 768px`):** 4 columns with `16px` gutters and `24px` (`1.5rem`) outer margins. All multi-column feature blocks stack vertically with `space-xl` (`2.5rem`) separation between major sections.

## Elevation & Depth

Visual hierarchy relies on **tonal surface layering** paired with **subtle, ambient shadows** rather than harsh borders.

- **Tonal Layers:** Alternate between crisp white (`#FFFFFF`) and warm beige (`#F5EFE6`) backgrounds to define distinct content zones without dividers.
- **Ambient Shadows:** Elevated cards, floating booking bars, and dropdown menus use extra-diffused, low-opacity shadows tinted with deep tropical green (`rgba(27, 59, 43, 0.06)` to `rgba(27, 59, 43, 0.10)`) with a `24px`–`32px` blur radius and `8px`–`12px` vertical offset.
- **Hover States:** Interactive cards gently lift by `2px`–`4px` with a slightly deepened ambient shadow, maintaining a calm, unhurried tactile feel.

## Shapes

A **Rounded (`2`)** shape language softens every architectural edge, echoing organic tropical forms.

- **Base Controls (`0.5rem` / `8px`):** Checkboxes, small tags, and compact utility buttons.
- **Cards & Containers (`1rem` / `16px` `rounded-lg` to `1.5rem` / `24px` `rounded-xl`):** Cabana showcase cards, image frames, and booking widgets use generous `16px`–`24px` corner radii.
- **Pill Elements:** Primary CTA buttons, filter chips, and status badges may use full pill radii (`9999px`) when paired with `16px`–`24px` card containers to create a cohesive, soft silhouette.

## Components

- **Buttons:** Primary buttons use deep tropical green (`#1B3B2B`) backgrounds with crisp white (`#FFFFFF`) text, `label-lg` typography, and `1.5rem` horizontal padding. Secondary buttons use warm beige (`#F5EFE6`) fills or `1px` `#C89D7C` outlines with `#1B3B2B` text.
- **Chips & Amenity Tags:** Pill-shaped (`9999px`) containers in `#F5EFE6` with `#1B3B2B` `label-sm` text; active filter chips transition to `#1B3B2B` fill with `#FFFFFF` text.
- **Input Fields & Date Pickers:** Crisp white (`#FFFFFF`) backgrounds with `1px` `#E8DFD1` borders, `0.75rem`–`1rem` corner radii, and `#1B3B2B` focus rings. Labels sit cleanly above inputs in `label-sm`.
- **Checkboxes & Radio Buttons:** `0.25rem` (`4px`) rounded squares for checkboxes and circles for radios, using `#C89D7C` borders at rest and `#1B3B2B` fills when selected.
- **Cabana & Suite Cards:** `1.5rem` (`24px`) rounded corners on `#FFFFFF` or `#F5EFE6` surfaces, featuring full-bleed `16:10` photography, `headline-sm` titles, `body-sm` descriptions, and subtle ambient shadows.
- **Floating Booking Bar:** A signature hospitality component—an elevated `#FFFFFF` pill or `rounded-xl` container housing check-in/out dates, guest count, and a primary `#1B3B2B` "Reserve" CTA.
- **Lists:** Clean vertical stacks with generous `space-md` (`1rem`) item gaps and subtle `#E8DFD1` hairline dividers only when dense scannability is required.