# AquaSmart Monitor — Design System

## 1. Design Overview

AquaSmart Monitor's landing page follows a **Professional IoT Monitoring Platform** design direction. The visual identity communicates reliability, real-time capability, and environmental awareness through a restrained, modern aesthetic.

The design avoids generic dashboard templates and instead draws from modern SaaS platforms, environmental monitoring systems, and scientific data interfaces. Depth is achieved exclusively through borders, background contrast, and typography hierarchy — never through shadows.

**Core Identity**: Clean → Intelligent → Reliable → Real-Time → Environmental → Professional

---

## 2. Color System

### Primary
| Token | Value | Usage |
|-------|-------|-------|
| `--primary` | `#0AB600` | Primary actions, healthy indicators, brand accent, active states |
| `--primary-hover` | `#089A00` | Button/link hover states |
| `--primary-subtle` | `rgba(10, 182, 0, 0.07)` | Light tinted icon backgrounds |
| `--primary-muted` | `rgba(10, 182, 0, 0.12)` | Icon background borders |

### Surfaces
| Token | Value | Usage |
|-------|-------|-------|
| `--bg` | `#F8F9FA` | Page background |
| `--surface` | `#FFFFFF` | Cards, primary content areas |
| `--surface-alt` | `#F1F3F5` | Alternating section backgrounds (Contact) |
| `--surface-raised` | `#FAFBFC` | Slightly elevated surfaces |

### Borders
| Token | Value | Usage |
|-------|-------|-------|
| `--border` | `#E5E7EB` | Default card/section borders |
| `--border-subtle` | `#F0F1F3` | Very subtle separators |
| `--border-strong` | `#D1D5DB` | Hover-state borders, emphasis borders |

### Text
| Token | Value | Usage |
|-------|-------|-------|
| `--text-primary` | `#111827` | Headings, main content, high emphasis |
| `--text-secondary` | `#4B5563` | Descriptions, labels, medium emphasis |
| `--text-tertiary` | `#9CA3AF` | Metadata, timestamps, low emphasis |
| `--text-inverse` | `#FFFFFF` | Text on dark backgrounds (hero, footer) |

### Semantic
| Token | Value | Usage |
|-------|-------|-------|
| `--success` | `#0AB600` | Normal / Healthy states |
| `--warning` | `#F59E0B` | Warning / Amber states |
| `--danger` | `#EF4444` | Critical / Red states |
| `--offline` | `#9CA3AF` | Offline / No data |

### Hero
| Token | Value | Usage |
|-------|-------|-------|
| `--hero-dark` | `#0F1A12` | Hero gradient start / footer background |
| `--hero-mid` | `#132A18` | Hero gradient midpoint |
| `--hero-accent` | `#0AB600` | Hero ambient glow |

---

## 3. Typography

### Font Family
**Plus Jakarta Sans** — loaded from Google Fonts with weights 400, 500, 600, 700.

```css
font-family: 'Plus Jakarta Sans', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
```

### Type Scale

| Element | Size | Weight | Line Height | Letter Spacing |
|---------|------|--------|-------------|----------------|
| Hero Title | `clamp(34px, 4.5vw, 56px)` | 700 | 1.08 | -0.5px |
| Section Title | `clamp(26px, 3.5vw, 40px)` | 700 | 1.2 | -0.3px |
| Card Title (Pillar) | 17px | 600 | 1.3 | — |
| Stat Value | `clamp(22px, 2.5vw, 32px)` | 700 | 1.1 | -0.3px |
| Metric Value | 22px | 700 | 1.1 | — |
| Body Text | 16px | 400 | 1.6 | — |
| Button Text | 15px | 600 | 1.4 | 0.2px |
| Stat Label | `clamp(13px, 1.4vw, 16px)` | 500 | — | — |
| Nav Link | 14px | 500 | — | 0.2px |
| Member Name | 14px | 600 | 1.3 | — |
| Card Description | 14px | 400 | 1.55 | — |
| Label (uppercase) | 10-12px | 500-600 | — | 0.5-1.2px |
| Metadata | 10-12px | 400 | — | 0.3px |

---

## 4. Spacing

Consistent 4px-based spacing scale:

| Token | Value | Common Usage |
|-------|-------|-------------|
| `4px` | 4px | Micro gaps, icon-text alignment |
| `8px` | 8px | Inner element spacing, tight gaps |
| `12px` | 12px | Compact card gaps, button-icon gaps |
| `16px` | 16px | Card padding (compact), mobile container |
| `20px` | 20px | Pillar grid gaps, stat icon gaps |
| `24px` | 24px | Container padding, card padding, grid gaps |
| `28px` | 28px | Pillar card internal padding |
| `32px` | 32px | Footer padding, section spacing on mobile |
| `36px` | 36px | CTA margin, section title bottom margin (tablet) |
| `40px` | 40px | Footer block padding |
| `48px` | 48px | Section title bottom margin, grid gaps |
| `56px` | 56px | Section block padding (tablet) |
| `64px` | 64px | — |
| `80px` | 80px | Section block padding (desktop), hero padding |

---

## 5. Border Radius

| Token | Value | Usage |
|-------|-------|-------|
| `--radius-sm` | 8px | Buttons, small elements, icon containers, nav links |
| `--radius-md` | 14px | Cards, live sensor card, member cards, partner cards |
| `--radius-lg` | 16px | Pillar cards, larger containers |
| `--radius-full` | 9999px | Pill shapes, scrollbar thumb, nav underlines |

---

## 6. Components

### Navigation
- **Position**: Sticky, top: 0
- **Background**: Semi-transparent white (95% opacity) with 12px backdrop blur
- **Height**: 72px desktop / 64px tablet+mobile
- **Separator**: 1px bottom border (`--border`)
- **Logo**: `logo.png` (36x36px) + brand title "Aqua Smart Monitor" + subtitle "by CoE STAS-RG" (regular weight)
- **Links**: 14px, 500 weight, `--text-secondary` → `--text-primary` on hover
- **Active indicator**: 2px green underline (`--primary`) on hover
- **Desktop Action**: Solid `#0AB600` primary button (`btn--nav`)
- **Mobile Menu**: Full-screen viewport overlay (`100dvh`), animated hamburger-to-close ('X') icon, full list of links, and integrated full-width solid LOGIN button at the bottom of the screen. Scroll-locked when opened.

### Buttons
| Variant | Background | Text | Border | Hover |
|---------|-----------|------|--------|-------|
| Primary | `--primary` | White | `--primary` | `--primary-hover` |
| Light | rgba(255,255,255,0.15) | White | rgba(255,255,255,0.3) | Increased opacity |
| Ghost | White | `--primary` | `--primary` | Filled green, white text |

- **Height**: ~44px (12px vertical padding + 2px border)
- **Radius**: 8px
- **Transition**: 200ms, subtle -1px translateY on hover
- **Focus**: 2px green outline with 2px offset

### Cards (General)
- **Background**: `--surface` (white)
- **Border**: 1px `--border`
- **Radius**: 14-16px
- **Hover**: Border darkens to `--border-strong`, optional subtle translateY(-3px)
- **No shadows** ever

### Metric Cards (Live Sensor)
- **Background**: Glassmorphic (rgba white 6%, 16px blur)
- **Border**: 1px rgba(255,255,255,0.1)
- **Live dot**: 7px green circle with outline-based pulse animation
- **Labels**: 10px uppercase, 0.8px letter spacing, 50% white opacity
- **Values**: 22px bold, tabular-nums, full white

### Impact Stats
- **Layout**: 3-column grid
- **Card**: White surface, 1px border, 14px radius, 24px padding
- **Icon container**: 56x56px, green-tinted background with green border
- **Value**: Bold, large clamp sizes
- **Label**: Medium weight, secondary text color

### Research Pillars
- **Layout**: 4-column grid (2 on tablet, 1 on mobile)
- **Card**: White surface, 1px border, 16px radius, 28px padding
- **Icon**: 52x52px solid green square with 8px radius, white icon
- **Hover**: Green border highlight, -3px lift

### Team Members
- **Layout**: 3-column grid (2 on tablet, 1 on mobile)
- **Card**: Horizontal layout, photo + text, 14px radius
- **Photo**: 56x56px, 8px radius, alt background with initials
- **Name**: 14px semibold
- **Role**: 12px medium, secondary color

### Status Badges
- **Green dot**: 7px circle, `--primary` background
- **Pulse animation**: Uses `outline` property (not box-shadow)
- **Duration**: 2s ease-out infinite

### Contact Items
- **Layout**: 4-column grid (2 on tablet, 1 on mobile)
- **Icon container**: 44x44px, green-tinted background, 8px radius
- **Label**: 14px semibold
- **Value**: 13px, secondary color, green on hover

### Footer & Contact (Unified)
- **Background**: Deep gradient `#0D1610` → `#080E0A` with 1px top border
- **Grid Layout**: 4 columns (Desktop: 1.35fr 0.85fr 1.25fr 1.15fr, Tablet: 2 cols, Mobile: 1 col)
- **Column 1 (Brand & Socials)**: `logo.png` + Brand name + Subtitle "by CoE STAS-RG" + description + 5 social media buttons (Instagram, LinkedIn, GitHub, YouTube, Website)
- **Column 2 (Navigation)**: Quick anchor links with hover animation
- **Column 3 (Contact Info)**: Email (`userstas@mail.com`), Phone (`+62 813-1514-3774`), Website (`www.stas-rg.com`), and Location with green badge icons
- **Column 4 (Campus Location)**: Embedded Google Maps card for Telkom University Bandung + location badge
- **Bottom Bar**: Copyright notice + metadata tags separated by green dot (`•`), fully responsive stack

---

## 7. Responsive Behavior

### Desktop (1440px / 1280px / 1024px)
- Full navigation bar with inline links
- Hero: 2-column grid (1.1fr + 0.9fr) with 3D model
- Stats: 3-column grid
- Pillars: 4-column → 2-column at 1024px
- Team: 3-column → 2-column at 1024px
- Contact: 4-column → 2-column at 1024px
- Container max-width: 1280px

### Tablet (768px / 820px)
- Hamburger navigation (mobile menu)
- Hero: Single column, stacked layout
- Stats: Single column
- All grids: 2-column at 1024px → 1-column at 560px
- Reduced section padding (56px)
- Nav height: 64px

### Mobile (390px / 375px)
- Compact container padding (16px)
- All grids: Single column
- Live sensor card: Static position (no absolute), full width
- Buttons: Flex fill width
- Reduced type sizes
- Section padding: 48px
- Compact icon/card sizes

---

## 8. Interaction States

### Hover
- **Buttons**: -1px translateY, color shift
- **Cards**: Border darkens, optional -3px lift (pillars)
- **Links**: Color from secondary → primary, green underline grows
- **Images**: Opacity increase (partners)

### Active
- **Buttons**: translateY(0) (flatten on press)

### Focus
- **All interactive elements**: 2px solid green outline, 2px offset
- Uses `:focus-visible` for keyboard-only indication
- 4px border-radius on outline

### Disabled
- Reduced opacity (0.5)
- `cursor: not-allowed`

### Loading
- Pulse animation on live dot (outline-based, not shadow)
- 2s ease-out infinite cycle

### Reduced Motion
- Respects `prefers-reduced-motion: reduce`
- All animations and transitions reduced to 0.01ms
- Scroll behavior set to `auto`

---

## 9. Accessibility

### Color Contrast
- Text on light backgrounds: `#111827` on `#F8F9FA` → ratio 14.7:1 ✓
- Text on dark backgrounds: `#FFFFFF` on `#0F1A12` → ratio 17.6:1 ✓
- Primary on white: `#0AB600` on `#FFFFFF` → Used primarily for non-text indicators and large text
- Secondary text: `#4B5563` on `#FFFFFF` → ratio 7.2:1 ✓

### Keyboard Navigation
- All interactive elements are tabbable
- Clear focus indicators (green outline)
- Skip-links supported via semantic HTML
- Mobile menu toggle has `aria-label`

### Semantic HTML
- `<header>`, `<nav>`, `<section>`, `<article>`, `<footer>` used correctly
- Heading hierarchy maintained (h1 → h2 → h3)
- Links have meaningful text
- Images have alt attributes
- SVGs have appropriate roles

### Motion Sensitivity
- `prefers-reduced-motion` media query disables all animations
- No auto-playing distracting animations (pulse is subtle)

### Status Communication
- Status is communicated through text labels, not just color
- Live sensor card includes textual "LIVE SENSOR DATA" label
- Metric labels clearly identify each value

---

## 10. Design Principles

| Principle | Description |
|-----------|-------------|
| **Clarity** | Information hierarchy answers "Is the system working?" immediately |
| **Consistency** | Uniform spacing, radius, typography, and interaction patterns |
| **Real-time visibility** | Live sensor data is prominent and clearly timestamped |
| **Environmental context** | Green primary conveys environmental monitoring identity |
| **Professionalism** | Restrained palette, no decorative excess, enterprise-grade feel |
| **Accessibility** | WCAG-compliant contrast, keyboard navigation, reduced motion support |
| **Responsiveness** | Purposeful layouts for every breakpoint, not just shrunk desktop |
| **No unnecessary decoration** | Zero shadows, minimal gradients, functional animations only |
