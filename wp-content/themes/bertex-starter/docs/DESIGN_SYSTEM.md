# Design System Documentation

This document serves as a reference for AI agents and developers implementing UI components within the Penn Woods ecosystem. The design system uses modern CSS features including `clamp()` for fluid responsiveness, `oklch` for color mixing, and CSS variables for theming.

**Important**: All variables are prefixed. The default prefix is `ab`, but this can be changed in the WP Admin. In this document, we assume the prefix is `ab`.

## 1. Typography

The system uses a split-scale fluid typography engine. Headings can be configured with more dramatic scaling than body text.

### Font Families
| Variable | Description |
|----------|-------------|
| `--ab-font-heading` | Main heading font stack |
| `--ab-font-body` | Body text font stack |

### Fluid Font Sizes
Font sizes scale fluidly between the minimum (mobile) and maximum (desktop) viewports.

| Variable | Step | Typical Usage |
|----------|------|---------------|
| `--ab-font-size-xs` | Extra Small | Metadata, captions, legal text |
| `--ab-font-size-sm` | Small | Auxillary text, UI labels |
| `--ab-font-size-base` | **Base** | Standard body text (p, li) |
| `--ab-font-size-lg` | Large | Lead paragraphs, h5, h6 |
| `--ab-font-size-xl` | Extra Large | Section headers, h4 |
| `--ab-font-size-xxl` | 2XL | Page titles, h3, h2 |
| `--ab-font-size-xxxl` | 3XL | Hero titles, h1 |

## 2. Colors

Colors rely on `oklch` color spaces. The system automatically generates a palette of 11 shades for every defined color.

### Core Colors (Configurable)
- `primary`
- `secondary`
- `accent`
- `text_primary`
- `text_secondary`

### Generated Variables
For each color (e.g., `primary`), the following variables are available:

| Variable | Shade | Description |
|----------|-------|-------------|
| `--ab-primary` | Base | The defined base color |
| `--ab-primary-50` | 50% lighter | Very light background tint |
| `--ab-primary-100` | 90% lighter | Light background |
| `--ab-primary-200` | 80% lighter | |
| `--ab-primary-300` | 60% lighter | |
| `--ab-primary-400` | 30% lighter | |
| `--ab-primary-500` | Base | Alias for base color |
| `--ab-primary-600` | 20% darker | Hover states |
| `--ab-primary-700` | 40% darker | Active states |
| `--ab-primary-800` | 60% darker | |
| `--ab-primary-900` | 80% darker | Deep contrast background |
| `--ab-primary-950` | 90% darker | Almost black |

*Repeat this pattern for `secondary`, `accent`, etc.*

## 3. Spacing

Spacing is fluid. It uses a "Base Min" and "Base Max" setting to derive a curve.

| Variable | Step | Multiplier (Approx) |
|----------|------|---------------------|
| `--ab-space-xs` | Extra Small | 0.5x Base |
| `--ab-space-sm` | Small | 0.75x Base |
| `--ab-space-md` | Medium | 1x Base |
| `--ab-space-lg` | Large | 1.5x Base |
| `--ab-space-xl` | Extra Large | 2x Base |
| `--ab-space-xxl` | 2XL | 3x Base |
| `--ab-space-section` | Section | 5x Base |

## 4. Border Radius

Radius variables are also fluid, shrinking on smaller devices.

| Variable | Step |
|----------|------|
| `--ab-radius-xs` | 0.2x Max |
| `--ab-radius-sm` | 0.4x Max |
| `--ab-radius-md` | 0.6x Max |
| `--ab-radius-lg` | 0.8x Max |
| `--ab-radius-xl` | 1.0x Max |
| `--ab-radius-2xl` | 1.2x Max |
| `--ab-radius-3xl` | 1.4x Max |
| `--ab-radius-4xl` | 1.6x Max |

## 5. Shadows

| Variable | Description |
|----------|-------------|
| `--ab-shadow-sm` | Subtle depth |
| `--ab-shadow-md` | Card / Dropdown |
| `--ab-shadow-lg` | Modal / Alert |
| `--ab-shadow-xl` | Floating action |

## 6. Motion (Animations)

| Variable | Value Type |
|----------|------------|
| `--ab-motion-ease-in` | cubic-bezier |
| `--ab-motion-ease-out` | cubic-bezier |
| `--ab-motion-ease-in-out` | cubic-bezier |
| `--ab-motion-duration-sm` | 150ms |
| `--ab-motion-duration-md` | 300ms |
| `--ab-motion-duration-lg` | 500ms |

## 7. Layout Utility

The system provides basic layout variables and utility classes.

### Variables
- `--ab-layout-max`: Max width of the main container (e.g., 1440px)
- `--ab-layout-text`: Max width for readable text blocks (e.g., 800px)

### Utility Classes
These classes are automatically generated in CSS:

```css
.ab-container {
  max-width: var(--ab-layout-max);
  margin-inline: auto;
  width: 100%;
  padding-inline: var(--ab-space-md);
}

.ab-container-text {
  max-width: var(--ab-layout-text);
  margin-inline: auto;
}

.ab-full-width {
  width: 100vw;
  margin-left: calc(50% - 50vw);
}
```
