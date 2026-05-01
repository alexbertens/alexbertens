# Bertex Starter Theme

A professional, minimal WordPress starter theme built for extensibility and reuse across multiple projects. Every design decision is a CSS custom property; every behaviour is behind a WordPress hook — making child-theme customisation clean and maintainable.

---

## Requirements

| Requirement | Version |
|---|---|
| WordPress | ≥ 6.4 |
| PHP | ≥ 8.0 |

---

## Installation

1. Copy the `bertex-starter/` folder into `wp-content/themes/`.
2. Activate the theme from **Appearance → Themes**.
3. Go to **Appearance → Menus** and assign the *Primary Navigation* location.
4. Assign footer widget areas from **Appearance → Widgets**.

---

## Creating a Child Theme

Create a folder `wp-content/themes/my-project/` with two files:

**`style.css`**
```css
/*!
 * Theme Name:   My Project
 * Template:     bertex-starter
 * Version:      1.0.0
 * Text Domain:  my-project
 */
```

**`functions.php`**
```php
<?php
// Enqueue parent + child stylesheets.
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'bertex-starter-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme( 'bertex-starter' )->get( 'Version' )
    );
    wp_enqueue_style(
        'my-project-style',
        get_stylesheet_uri(),
        [ 'bertex-starter-style' ],
        wp_get_theme()->get( 'Version' )
    );
} );
```

Then override **CSS custom properties** in your child `style.css`:

```css
:root {
    --color-primary: #0f4c81;
    --color-accent:  #f97316;
    --font-heading:  'Playfair Display', Georgia, serif;
    --container-xl:  1400px;
}
```

---

## File Structure

```
bertex-starter/
├── style.css                   Theme header + complete base stylesheet
├── functions.php               Bootstrap — loads all inc/ files
├── theme.json                  Block editor colours, typography, spacing
│
├── inc/
│   ├── setup.php               Theme supports, nav menus, sidebars, image sizes
│   ├── enqueue.php             Scripts & stylesheets
│   ├── template-tags.php       Template helper functions
│   ├── customizer.php          Customizer API (settings, controls, live preview CSS)
│   └── helpers.php             Breadcrumbs, SVG icons, copyright, schema, etc.
│
├── template-parts/
│   ├── header/
│   │   ├── site-branding.php   Logo + site title + description
│   │   └── navigation.php      Primary nav + mobile toggle
│   ├── content/
│   │   ├── content.php         Default post card (loop / archive)
│   │   ├── content-page.php    Static page
│   │   ├── content-none.php    No results placeholder
│   │   └── content-search.php  Search result card
│   └── footer/
│       └── site-info.php       Extra footer slot (hook: btx_footer_site_info)
│
├── assets/
│   ├── css/
│   │   └── editor-style.css    Block editor styles (mirrors style.css variables)
│   ├── js/
│   │   ├── navigation.js       Accessible menu: toggle, keyboard, touch
│   │   ├── main.js             Sticky header, back-to-top, smooth scroll, lazy images
│   │   └── customizer-preview.js Live-preview bindings for Customizer
│   └── images/
│       └── icons/              SVG icons (used by btx_icon())
│
├── index.php                   Fallback template
├── front-page.php              Static front page
├── single.php                  Single post
├── page.php                    Static page
├── archive.php                 Category / tag / author / date archives
├── search.php                  Search results
├── 404.php                     404 error
├── header.php                  Opening HTML, skip link, site header
├── footer.php                  Footer widgets, site-info, closing HTML
├── sidebar.php                 Primary sidebar
└── comments.php                Comments list + form
```

---

## CSS Architecture

All design tokens live as **CSS custom properties** in `:root` inside `style.css`. Override any of them in your child theme without touching the parent.

### Key categories

| Category | Example variable |
|---|---|
| Brand colours | `--color-primary`, `--color-accent` |
| Semantic colours | `--color-text`, `--color-bg`, `--color-border` |
| Typography | `--font-base`, `--font-heading`, `--text-4xl` |
| Spacing | `--space-4`, `--space-8`, `--space-16` |
| Layout | `--container-xl`, `--content-width`, `--wide-width` |
| Shadows | `--shadow-sm`, `--shadow-md`, `--shadow-lg` |
| Radii | `--radius-base`, `--radius-lg`, `--radius-full` |
| Transitions | `--transition-fast`, `--transition-base` |
| Z-index | `--z-dropdown`, `--z-sticky`, `--z-modal` |

---

## Hooks Reference

### Actions

| Hook | Description |
|---|---|
| `btx_before_breadcrumbs` | Before the breadcrumb `<nav>`. |
| `btx_after_breadcrumbs` | After the breadcrumb `<nav>`. |
| `btx_footer_site_info` | Extra content inside `template-parts/footer/site-info.php`. |
| `btx_register_block_patterns` | Register custom block patterns on `init`. |
| `btx_customizer_register` | Add Customizer settings in child theme (receives `$wp_customize`). |

### Filters

| Filter | Description |
|---|---|
| `btx_nav_menus` | Array of registered navigation menus. |
| `btx_image_sizes` | Array of registered image sizes. |
| `btx_sidebars` | Array of registered sidebars. |
| `btx_show_sidebar` | Boolean — whether to display the sidebar. |
| `btx_excerpt_word_count` | Integer — word count for `the_excerpt()`. |
| `btx_excerpt_more_text` | String — the "read more" link HTML. |
| `btx_script_data` | Array passed to `btxData` JS object via `wp_localize_script`. |
| `btx_post_formats` | Array of supported post formats. |
| `btx_custom_logo_args` | Arguments for `add_theme_support( 'custom-logo' )`. |
| `btx_custom_header_args` | Arguments for `add_theme_support( 'custom-header' )`. |
| `btx_custom_background_args` | Arguments for `add_theme_support( 'custom-background' )`. |
| `btx_starter_content` | The starter content array. |
| `btx_customizer_colors` | Array of Customizer colour settings. |

---

## Customizer Panels

Navigate to **Appearance → Customize → Theme Options**:

- **Header** — sticky header toggle
- **Brand Colours** — primary, accent, dark
- **Typography** — base font size
- **Footer** — copyright text, show/hide footer nav
- **Layout** — max container width

All settings use `postMessage` transport for live preview.

---

## Registered Image Sizes

| Slug | Width | Height | Cropped |
|---|---|---|---|
| `abs-featured` | 1200 | 630 | Yes |
| `abs-card` | 600 | 400 | Yes |
| `abs-square` | 400 | 400 | Yes |
| `abs-wide` | 1600 | 900 | Yes |

---

## JavaScript (btxData)

The `btxData` object is available globally:

```javascript
btxData.ajaxUrl   // WordPress AJAX URL
btxData.nonce     // Nonce for AJAX requests
btxData.i18n      // Translatable strings
```

---

## Internationalisation

All user-facing strings are wrapped in `__()`, `esc_html__()`, etc. with the text domain `bertex-starter`. Generate a `.pot` file using WP-CLI:

```bash
wp i18n make-pot . languages/bertex-starter.pot --domain=bertex-starter
```

---

## Performance Notes

- Scripts use `strategy: defer` — no render blocking.
- Child theme stylesheet is only loaded when a child theme is active.
- All images use `loading="lazy"` by default via WordPress core.
- Native CSS custom properties eliminate SASS compile steps.

---

## Contributing / Extending

1. **New template** → add to `template-parts/` and call via `get_template_part()`.
2. **New sidebar** → add to the `btx_sidebars` filter or extend `btx_widgets_init`.
3. **New Customizer setting** → hook into `btx_customizer_register`.
4. **New block pattern** → hook into `btx_register_block_patterns`.
5. **New image size** → filter `btx_image_sizes`.

---

## License

GNU General Public License v2 or later — https://www.gnu.org/licenses/gpl-2.0.html
