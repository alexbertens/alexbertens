# WordPress Design System Plugin — AI Prompt Series

This document contains a series of AI prompts to regenerate the Design System plugin as a **fully standalone WordPress plugin** that can be installed on any website. Work through each prompt in order. Each prompt builds on the previous one.

---

## Overview: What This Plugin Does

The plugin provides a **WordPress admin UI** (under Appearance → Design System) for configuring a complete design token system. On save, it writes three CSS files directly to the active theme's `assets/css/` folder and optionally updates `theme.json`. These files are then enqueued on the frontend.

**Core Features:**
- Configurable CSS variable prefix (default: `ab`, but any site can use `site`, `ds`, etc.)
- Fluid responsive values using `clamp()` calculated between a min and max viewport
- OKLCH color system with 15 auto-generated shades per color (05–950)
- Split-scale fluid typography (separate scaling ratios for body text vs. headings)
- Fluid spacing with semantic step names (xs, sm, md, lg, xl, xxl, section)
- Fluid border radius with consistent multiplier steps
- Box shadow and motion/animation token definitions
- Layout utility variables and CSS classes
- Live preview iframe in the admin UI that reflects changes before saving
- `@font-face` generation from woff2 files found in `assets/fonts/`
- WordPress Block Editor integration via `theme.json` generation

**Generated Files (written to active theme `/assets/css/`):**
1. `reset.css` — Minimal CSS reset
2. `variables.css` — All design tokens as CSS custom properties + layout utility classes
3. `typography.css` — `@font-face` rules + all fluid font-size/font-family/spacing/radius variables in `:root`

---

## Prompt 1 — Plugin Scaffold

> **Goal:** Create the main plugin file and folder structure.

```
Create a standalone WordPress plugin called "Design System Manager".

Plugin details:
- Plugin Name: Design System Manager
- Plugin URI: (leave blank)
- Description: Manage a token-based CSS design system for any WordPress theme. Generates fluid CSS variables for colors, typography, spacing, radius, shadows, and motion.
- Version: 1.0.0
- Requires at least: WordPress 6.0
- Requires PHP: 8.0
- License: GPL v2 or later

File structure to create:
design-system-manager/
├── design-system-manager.php   (main plugin file)
├── includes/
│   └── class-design-system.php
└── assets/
    ├── admin.css
    └── js/
        └── design-system-admin.js

Rules:
- Define a plugin constant DSM_PLUGIN_URL and DSM_PLUGIN_PATH
- The main file should only bootstrap: define constants, require the class file, and instantiate the class on `plugins_loaded`
- No WooCommerce, no ACF, no site-specific code — this must be fully portable
- Add activation and deactivation hooks pointing to static methods on the main class
- Prevent direct access with a check for ABSPATH
```

---

## Prompt 2 — PHP Class: Constructor & Admin Menu

> **Goal:** Build the `Design_System_Manager` PHP class with its admin menu registration and asset enqueueing.

```
Inside `includes/class-design-system.php`, create a class called `Design_System_Manager`.

Constructor should hook into:
- `admin_menu` → add_admin_menu()
- `admin_enqueue_scripts` → enqueue_admin_assets()
- `wp_enqueue_scripts` → enqueue_frontend_assets() at priority 20
- `wp_ajax_dsm_save_design_system` → ajax_save_settings()

Admin menu:
- Add a submenu page under `themes.php` (Appearance)
- Page title: "Design System"
- Menu title: "Design System"
- Capability: `manage_options`
- Slug: `design-system-manager`
- Callback: render_admin_page()

render_admin_page() outputs:
<div class="wrap">
  <h1>Design System</h1>
  <div id="dsm-design-system-app"><p>Loading...</p></div>
</div>

enqueue_admin_assets($hook):
- Only run if hook is `appearance_page_design-system-manager`
- Enqueue admin.css from plugin assets folder
- Enqueue design-system-admin.js from plugin assets/js folder, dependency: ['jquery'], in footer
- Use wp_localize_script to pass object `dsmData` containing:
  - ajaxUrl: admin_url('admin-ajax.php')
  - nonce: wp_create_nonce('dsm_nonce')
  - settings: get_option('dsm_settings', $this->get_defaults())
  - availableFonts: $this->get_available_fonts()
  - themeAssetUrl: get_template_directory_uri() . '/assets'

enqueue_frontend_assets():
- Enqueue reset.css, variables.css, typography.css from active theme's assets/css/ folder
- Only enqueue if the files exist (use file_exists check on server path)
- Use get_template_directory_uri() for the URL and get_template_directory() for the path check
- Handle versions by using filemtime() of the file for cache busting
```

---

## Prompt 3 — PHP Class: Default Settings

> **Goal:** Define the full default settings array that drives the entire system.

```
Add a private method `get_defaults()` to the Design_System_Manager class. It returns an array with these exact keys and default values:

prefix: 'dsm'

viewports:
  min: 375 (mobile breakpoint in px)
  max: 1440 (desktop breakpoint in px)

colors: (OKLCH values as strings)
  primary: 'oklch(60% 0.2 250)'
  secondary: 'oklch(40% 0.2 250)'
  accent: 'oklch(60% 0.2 30)'
  text_primary: 'oklch(20% 0 0)'
  text_secondary: 'oklch(40% 0 0)'

typography:
  font_heading: 'system-ui'
  font_body: 'system-ui'
  --- Body/small text settings ---
  base_min: 16      (mobile base font size in px)
  base_max: 20      (desktop base font size in px)
  scale_min: 1.2    (modular scale ratio at mobile)
  scale_max: 1.25   (modular scale ratio at desktop)
  --- Heading-specific settings (override for larger visual steps) ---
  heading_base_min: 16
  heading_base_max: 20
  heading_scale_min: 1.2
  heading_scale_max: 1.25
  steps: ['sm', 'xs', 'base', 'lg', 'xl', 'xxl', 'xxxl']

spacing:
  base_min: 14   (mobile base spacing in px)
  base_max: 20   (desktop base spacing in px)
  steps: ['xs', 'sm', 'md', 'lg', 'xl', 'xxl', 'section']

radius:
  base_min: 4   (mobile base radius in px)
  base_max: 10  (desktop base radius in px)
  steps: (associative array, step name => multiplier float)
    xs: 0.2, sm: 0.4, md: 0.6, lg: 0.8, xl: 1.0, 2xl: 1.2, 3xl: 1.4, 4xl: 1.6

shadows: (standard box-shadow CSS strings)
  sm: '0 1px 2px 0 rgb(0 0 0 / 0.05)'
  md: '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)'
  lg: '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)'
  xl: '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)'

motion: (CSS timing values)
  ease_in: 'cubic-bezier(0.4, 0, 1, 1)'
  ease_out: 'cubic-bezier(0, 0, 0.2, 1)'
  ease_in_out: 'cubic-bezier(0.4, 0, 0.2, 1)'
  duration_sm: '150ms'
  duration_md: '300ms'
  duration_lg: '500ms'
```

---

## Prompt 4 — PHP Class: AJAX Save & File Generation Entry Point

> **Goal:** Wire up the AJAX save handler and the main file generation dispatcher.

```
Add two methods to Design_System_Manager:

1. ajax_save_settings():
- Verify nonce: check_ajax_referer('dsm_nonce', 'nonce')
- Check capability: current_user_can('manage_options'), send wp_send_json_error('Permission denied') if not
- Decode the posted 'settings' param: json_decode(stripslashes($_POST['settings']), true)
- Basic validation: settings must be an array, otherwise send error
- Sanitize the prefix field with sanitize_key()
- Sanitize all color values with sanitize_text_field()
- Store with update_option('dsm_settings', $settings)
- Call $this->generate_design_system_files($settings)
- Send wp_send_json_success('Settings saved and CSS files regenerated.')

2. generate_design_system_files($settings):
- Resolve the active theme's css output directory: get_template_directory() . '/assets/css'
- Create the directory if it does not exist using wp_mkdir_p()
- Call three private generation methods:
    $this->generate_variables_css($settings, $css_dir)
    $this->generate_typography_css($settings, $css_dir)
    $this->generate_reset_css($css_dir)
- Optionally call $this->generate_theme_json($settings) — wrap in a check for a 'update_theme_json' key in settings being true
- Return true on success

Important: extract the prefix at the top of each generation method so all variable names are properly namespaced.
```

---

## Prompt 5 — PHP Class: CSS Variable Generation (variables.css)

> **Goal:** Generate the `variables.css` file containing all design tokens.

```
Add a private method `generate_variables_css($settings, $css_dir)` to Design_System_Manager.

It writes a file to $css_dir . '/variables.css'.

Logic:

$prefix = $settings['prefix'] ?? 'dsm';
$defaults = $this->get_defaults();

Open :root { block.

COLORS:
Iterate $settings['colors']. For each key => value:
- Convert underscores in key to hyphens for the slug
- Write: --{prefix}-{slug}: {value};
- Then generate 11 shade variables using color-mix():
  - 50:  color-mix(in oklch, var(--{prefix}-{slug}), white 95%)
  - 100: color-mix(in oklch, var(--{prefix}-{slug}), white 90%)
  - 200: color-mix(in oklch, var(--{prefix}-{slug}), white 80%)
  - 300: color-mix(in oklch, var(--{prefix}-{slug}), white 60%)
  - 400: color-mix(in oklch, var(--{prefix}-{slug}), white 30%)
  - 500: var(--{prefix}-{slug})   ← alias for the base
  - 600: color-mix(in oklch, var(--{prefix}-{slug}), black 20%)
  - 700: color-mix(in oklch, var(--{prefix}-{slug}), black 40%)
  - 800: color-mix(in oklch, var(--{prefix}-{slug}), black 60%)
  - 900: color-mix(in oklch, var(--{prefix}-{slug}), black 80%)
  - 950: color-mix(in oklch, var(--{prefix}-{slug}), black 90%)

SHADOWS:
$shadows = $settings['shadows'] ?? $defaults['shadows'];
For each key => val: --{prefix}-shadow-{key}: {val};

MOTION:
$motion = $settings['motion'] ?? $defaults['motion'];
For each key => val: convert underscores to hyphens in key.
Write: --{prefix}-motion-{key}: {val};

LAYOUT:
--{prefix}-layout-max: 1440px;
--{prefix}-layout-text: 800px;

Close } for :root.

Then append utility classes (NOT inside :root):
.{prefix}-container { max-width: var(--{prefix}-layout-max); margin-left: auto; margin-right: auto; width: 100%; padding-left: var(--{prefix}-space-md); padding-right: var(--{prefix}-space-md); }
.{prefix}-container-text { max-width: var(--{prefix}-layout-text); margin-left: auto; margin-right: auto; }
.{prefix}-full-width { max-width: 100%; width: 100%; margin-left: calc(-50vw + 50%); margin-right: calc(-50vw + 50%); }

Write the complete string to file using file_put_contents().
```

---

## Prompt 6 — PHP Class: Fluid Clamp Calculation

> **Goal:** Implement the reusable `get_clamp()` method that all fluid values depend on.

```
Add a private method `get_clamp($min_size, $max_size, $min_vp, $max_vp)` to Design_System_Manager.

Parameters are all in pixels (floats).

The method converts to rem assuming 1rem = 10px (because the reset sets html { font-size: 62.5% }).

Logic:
$min_rem = $min_size / 10;
$max_rem = $max_size / 10;

If min equals max, return "{$min_rem}rem" directly.

Otherwise calculate a linear interpolation slope:
$slope = ($max_size - $min_size) / ($max_vp - $min_vp);
$y_intersect = (-1 * $min_vp * $slope) + $min_size;
$y_intersect_rem = $y_intersect / 10;
$slope_vw = $slope * 100;

Return:
clamp({min_rem}rem, {y_intersect_rem}rem + {slope_vw}vw, {max_rem}rem)

Use 4 decimal places for all float values with number_format($value, 4, '.', '').

Example output: clamp(1.6000rem, 0.7619rem + 0.8889vw, 2.0000rem)
```

---

## Prompt 7 — PHP Class: Typography & Spacing CSS Generation (typography.css)

> **Goal:** Generate the `typography.css` file containing `@font-face` rules and all fluid variables.

```
Add a private method `generate_typography_css($settings, $css_dir)` to Design_System_Manager.

It writes to $css_dir . '/typography.css'.

The file has two parts: @font-face rules first, then a :root block.

--- PART 1: @font-face rules ---

Call $this->get_available_fonts() to get fonts in the active theme's assets/fonts/ directory.

For each font the user has selected (font_heading or font_body, skip 'system-ui'):
Loop through each .woff2 variant file for that font.
Detect weight and style from the filename (case-insensitive):
  - contains 'bold' → weight: 700
  - contains 'semibold' → weight: 600
  - contains 'medium' → weight: 500
  - contains 'light' → weight: 300
  - contains 'italic' → style: italic
  - default: weight: 400, style: normal

Generate:
@font-face {
  font-family: '{FontName}';
  src: url('{themeUri}/assets/fonts/{FontName}/{filename}') format('woff2');
  font-weight: {weight};
  font-style: {style};
  font-display: swap;
}

--- PART 2: :root block ---

FONT FAMILIES:
If font_heading is not 'system-ui': --{prefix}-font-heading: '{FontName}', sans-serif;
Else: --{prefix}-font-heading: system-ui, sans-serif;
Same pattern for font_body → --{prefix}-font-body

FLUID FONT SIZES:
Define steps with their modular scale power (exponent):
  xs: -2, sm: -1, base: 0, lg: 1, xl: 2, xxl: 3, xxxl: 4

For power <= 1 (xs, sm, base, lg): use body typography config (base_min, base_max, scale_min, scale_max)
For power > 1 (xl, xxl, xxxl): use heading typography config (heading_base_min, heading_base_max, heading_scale_min, heading_scale_max)
Fall back to body config if heading config keys are missing.

Calculate: 
$min_size = $base_min * pow($scale_min, $power)
$max_size = $base_max * pow($scale_max, $power)
$clamp = $this->get_clamp($min_size, $max_size, $vp_min, $vp_max)

Write: --{prefix}-font-size-{step}: {clamp};

FLUID SPACING:
Steps with multipliers: xs=0.5, sm=0.75, md=1, lg=1.5, xl=2, xxl=3, section=5
$min = $spacing_base_min * $multiplier
$max = $spacing_base_max * $multiplier
Write: --{prefix}-space-{step}: {clamp};

FLUID RADIUS:
Steps with multipliers from defaults['radius']['steps']: xs=0.2, sm=0.4, md=0.6, lg=0.8, xl=1.0, 2xl=1.2, 3xl=1.4, 4xl=1.6
Calculate ratio = base_min / base_max (the compression factor going to mobile)
$max_val = base_max * $multiplier
$min_val = $max_val * $ratio
Write: --{prefix}-radius-{step}: {clamp};

Close :root.
Write the concatenated string to file.
```

---

## Prompt 8 — PHP Class: Reset CSS & Theme JSON Generation

> **Goal:** Generate the minimal reset and the WordPress block editor `theme.json`.

```
Add two more private methods to Design_System_Manager:

--- generate_reset_css($css_dir) ---
Write to $css_dir . '/reset.css':

/* Modern CSS Reset for Design System Manager */
*, *::before, *::after { box-sizing: border-box; }
html { font-size: 62.5%; }
body { font-size: 1.6rem; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
img, picture, video, canvas, svg { display: block; max-width: 100%; }
input, button, textarea, select { font: inherit; }
p, h1, h2, h3, h4, h5, h6 { overflow-wrap: break-word; margin: 0; }

--- generate_theme_json($settings) ---
Writes to the active theme root: get_template_directory() . '/theme.json'

IMPORTANT: Read the existing theme.json first. If it exists, decode it and MERGE only the settings.color.palette, settings.typography.fontSizes, settings.typography.fontFamilies, settings.spacing.spacingSizes, and settings.layout sections. Preserve all other existing theme.json keys. Only write if changes were actually made.

Build the color palette array:
- For each color key in $settings['colors']:
  - Add base entry: slug="{slug}", color="var(--{prefix}-{slug})", name="{Label}"
  - Add shade entries for 50,100,200,300,400,500,600,700,800,900,950:
    slug="{slug}-{shade}", color="var(--{prefix}-{slug}-{shade})"

Build fontSizes array with slugs: xs, sm, base, lg, xl, xxl, xxxl
Each size: "var(--{prefix}-font-size-{slug})"

Build fontFamilies array:
- slug: 'heading', fontFamily: "var(--{prefix}-font-heading)", name: 'Heading'
- slug: 'body', fontFamily: "var(--{prefix}-font-body)", name: 'Body'

Build spacingSizes array with slugs: xs, sm, md, lg, xl, xxl, section
Each size: "var(--{prefix}-space-{slug})"

Layout: contentSize: "var(--{prefix}-layout-text)", wideSize: "var(--{prefix}-layout-max)"

Write with json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).
```

---

## Prompt 9 — PHP Class: Font Scanner Utility

> **Goal:** Implement the font discovery method that scans the active theme.

```
Add a private method `get_available_fonts()` to Design_System_Manager.

Logic:
- $fonts_dir = get_template_directory() . '/assets/fonts'
- If the directory does not exist, return an empty array
- Use glob($fonts_dir . '/*', GLOB_ONLYDIR) to find subdirectories
- For each subdirectory:
  - $font_name = basename($dir)
  - $files = glob($dir . '/*.woff2')
  - If no .woff2 files found, skip this directory
  - Build: ['name' => $font_name, 'variants' => [array of just the base filenames]]
- Return the array

This method is used both in enqueue_admin_assets() (passed to JS as availableFonts) and in generate_typography_css() for @font-face generation.
```

---

## Prompt 10 — JavaScript: Admin UI Render Function

> **Goal:** Build the admin UI HTML structure in `design-system-admin.js`.

```
In assets/js/design-system-admin.js, build a vanilla JS admin interface that mounts inside #dsm-design-system-app.

The script receives `dsmData` (localized by PHP) with: ajaxUrl, nonce, settings, availableFonts, themeAssetUrl.

State management:
- Keep a single `state` object with state.settings mirroring dsmData.settings
- Ensure sub-objects exist on load: settings.typography, settings.spacing, settings.radius, settings.viewports, settings.colors

render() function builds HTML as a string and sets app.innerHTML. Sections:

1. GLOBAL SETTINGS
   - Text input for prefix (id: dsm-prefix, value: state.settings.prefix)

2. VIEWPORTS
   - Number inputs for min and max viewport (class: dsm-vp, data-key: min/max)

3. COLORS
   - For each color key in state.settings.colors: label + color picker input
     (type="color" won't work directly for OKLCH — use type="text" with a live preview swatch div next to it showing background-color)
   - Add/Remove color buttons

4. TYPOGRAPHY — two subsections:
   a. Body Typography: font_body select (system-ui + available fonts), base_min, base_max, scale_min, scale_max
   b. Heading Typography: font_heading select, heading_base_min, heading_base_max, heading_scale_min, heading_scale_max

5. LIVE PREVIEW (iframe)
   - Viewport simulation slider (320–1920px range) with label showing current simulated width
   - iframe that receives injected CSS and preview HTML (see Prompt 11)

6. SPACING & RADIUS
   - spacing: base_min, base_max inputs
   - radius: base_min, base_max inputs
   - Radius visual preview: 3 boxes showing different radius steps

7. SHADOWS & MOTION
   - Text inputs for each shadow (sm, md, lg, xl)
   - Text inputs for each motion value

8. SAVE BUTTON
   - id: dsm-save-ds, class: button button-primary button-large
   - Status span: id: dsm-save-status

After setting innerHTML, call attachEvents() and initPreviewIframe().
```

---

## Prompt 11 — JavaScript: Live Preview Iframe

> **Goal:** Build the live preview system that shows typography and spacing at any simulated viewport.

```
Add two functions to design-system-admin.js:

--- generateLiveCSS() ---
Mirrors the PHP CSS generation logic in JavaScript.
Reads from state.settings.
Returns a complete CSS string starting with :root { ... }.

Include:
- All color variables and their 11 shades (using color-mix in oklch)
- Font family variables
- All font-size-{step} clamp values (xs through xxxl) — use the getClamp() JS function
- All space-{step} clamp values
- All radius-{step} clamp values
- Shadow variables
- Motion variables
- Layout variables

--- getClamp(minSize, maxSize, minVp, maxVp) ---
Exact JS mirror of the PHP get_clamp() method:
- Convert px to rem dividing by 10
- If equal, return static rem value
- slope = (maxSize - minSize) / (maxVp - minVp)
- yIntersect = (-1 * minVp * slope) + minSize
- return `clamp(${(minSize/10).toFixed(4)}rem, ${(yIntersect/10).toFixed(4)}rem + ${(slope*100).toFixed(4)}vw, ${(maxSize/10).toFixed(4)}rem)`

--- initPreviewIframe() ---
- Get the iframe element by id dsm-preview-iframe
- Build an HTML document string that:
  - Injects the generated CSS into a <style> tag
  - Shows a typography specimen: heading samples (xxxl, xxl, xxl, xl, lg, base, sm, xs) with their variable names as labels
  - Shows color swatches for each defined color and its shades
  - Shows spacing swatches (visual bars)
  - Uses the actual CSS variables so the preview is live
- Write this HTML to the iframe using: iframe.contentDocument.open(); iframe.contentDocument.write(html); iframe.contentDocument.close();

--- Viewport simulation slider ---
When the slider value changes:
- Set the iframe's style.width to the slider value in px
- Update the label to show "Simulated: {value}px"
- The iframe's internal CSS variables recalculate fluidly because clamp() responds to the iframe width
```

---

## Prompt 12 — JavaScript: Event Binding & AJAX Save

> **Goal:** Wire all inputs to state updates and save to the server via AJAX.

```
Add an `attachEvents()` function to design-system-admin.js.

Input bindings (use event delegation on the app container, not individual elements):

- #dsm-prefix input → state.settings.prefix = value; re-render (debounced 300ms)
- .dsm-vp inputs → state.settings.viewports[data-key] = parseFloat(value); updatePreview()
- .dsm-typo inputs/selects → state.settings.typography[data-key] = value (parse floats where appropriate); updatePreview()
- .dsm-spacing inputs → state.settings.spacing[data-key] = parseFloat(value); updatePreview()
- .dsm-radius inputs → state.settings.radius[data-key] = parseFloat(value); updatePreview()
- .dsm-color inputs → state.settings.colors[data-key] = value; updatePreview() (update swatch live)
- .dsm-shadow inputs → state.settings.shadows[data-key] = value
- .dsm-motion inputs → state.settings.motion[data-key] = value
- #dsm-vp-simulation range → resize iframe, update label (no state change needed)
- #dsm-save-ds button → saveSettings()

updatePreview():
- Regenerate CSS with generateLiveCSS()
- Inject it into the iframe's existing <style> tag using iframe.contentDocument.querySelector('style').textContent = newCSS
- (Faster than full reinit)

saveSettings():
- Show "Saving..." in status span
- Collect state.settings, JSON.stringify it
- Send via jQuery $.post to dsmData.ajaxUrl with action: 'dsm_save_design_system', nonce: dsmData.nonce, settings: jsonString
- On success: show "Saved!" with a green color for 3 seconds
- On error: show the error message in red

Debounce helper:
function debounce(fn, delay) {
  let timer;
  return function(...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}
```

---

## Prompt 13 — Admin CSS

> **Goal:** Style the admin interface to be clean and functional.

```
Create assets/admin.css for the Design System Manager admin page.

Style the following structure:
- .dsm-form: max-width 960px
- .dsm-section: margin-bottom 30px; border-top 1px solid #ddd; padding-top 20px
- .dsm-subsection: background #f9f9f9; padding 16px; border-radius 6px; margin-bottom 16px
- .dsm-grid: display grid; grid-template-columns 1fr 1fr; gap 16px; max-width 760px
- .dsm-control: margin-bottom 8px
- .dsm-control label: display block; margin-bottom 4px; font-weight 500; font-size 13px
- .dsm-control input, .dsm-control select: width 100%; box-sizing border-box; padding 6px 8px; border 1px solid #8c8f94; border-radius 4px
- .dsm-visualizer: background white; border 1px solid #ddd; border-radius 6px; padding 20px; margin-top 12px
- .dsm-color-swatch: display inline-block; width 28px; height 28px; border-radius 50%; border 1px solid rgba(0,0,0,0.15); margin-right 8px; vertical-align middle; flex-shrink 0
- .dsm-color-row: display flex; align-items center; margin-bottom 10px; gap 8px
- .dsm-iframe-container: border 1px solid #ddd; overflow hidden; background white
- .dsm-iframe-container iframe: border none; transition width 0.2s ease; height 580px
- #dsm-save-status: margin-left 12px; font-style italic
- h2 within .dsm-section: margin-top 0; font-size 18px
- h3 within .dsm-subsection: margin-top 0; font-size 14px; text-transform uppercase; letter-spacing 0.05em; color #666

Use WordPress admin color variables where possible: --wp-admin-theme-color for accents.
```

---

## Prompt 14 — Portability & Final Polish

> **Goal:** Make the plugin fully portable and production-ready.

```
Review the Design_System_Manager plugin for the following portability concerns and fix any issues:

1. THEME AGNOSTIC OUTPUT
The CSS files are written to the active theme's assets/css/ directory. Add a filter `dsm_output_directory` that allows themes to override this path:
$css_dir = apply_filters('dsm_output_directory', get_template_directory() . '/assets/css');

2. PREFIX HANDLING
The AJAX action name uses 'dsm_save_design_system'. Make sure the JS action name matches exactly. The nonce name 'dsm_nonce' must match between PHP and JS.

3. ACTIVATION HOOK
On activation (static activate() method):
- Generate CSS files using default settings if no saved settings exist
- Create the theme assets/css directory if it does not exist
- Store a version number in options: update_option('dsm_version', '1.0.0')

4. DEACTIVATION HOOK (static deactivate() method):
- Do NOT delete CSS files on deactivation (they should persist in the theme)
- Do NOT delete settings

5. UNINSTALL
Create uninstall.php in the plugin root:
- Delete the 'dsm_settings' option
- Delete the 'dsm_version' option
- Do NOT delete the generated CSS files from the theme

6. SECURITY REVIEW
- All AJAX handlers must verify nonce and capability
- All settings from POST must be sanitized before saving
- Sanitize color values as text fields
- Sanitize prefix with sanitize_key()
- Sanitize numeric values with floatval() or intval()
- The file_put_contents calls must only write to paths within the active theme directory — validate the output path starts with get_template_directory()

7. README
Add a README.md to the plugin folder documenting:
- Installation
- How to configure (the admin UI)
- How to use variables in theme CSS (with the prefix)
- The filter hook dsm_output_directory
- The generated file list
```

---

## Summary: Complete File List

After running all prompts, the plugin should have this structure:

```
design-system-manager/
├── design-system-manager.php      # Main plugin bootstrap
├── uninstall.php                  # Clean uninstall
├── README.md                      # Documentation
├── includes/
│   └── class-design-system.php   # Core PHP class (all logic)
└── assets/
    ├── admin.css                  # Admin page styles
    └── js/
        └── design-system-admin.js  # Admin UI + live preview
```

**Output (written to active theme `assets/css/`):**
- `reset.css`
- `variables.css`
- `typography.css`

**Output (optionally updated in active theme root):**
- `theme.json`

---

## Key Design Decisions to Preserve

| Decision | Reason |
|----------|--------|
| `1rem = 10px` assumption | Reset sets `html { font-size: 62.5% }`, so all rem math divides by 10 |
| OKLCH color space | Perceptually uniform; `color-mix()` in oklch produces visually even shades |
| Split typography scales | Headings (xl+) need more dramatic size jumps than body text |
| `clamp()` for all fluid values | Eliminates the need for any media queries in consuming code |
| Prefix variable pattern | `--{prefix}-{category}-{step}` allows multiple instances or easy global renaming |
| Files written to theme, not plugin | CSS must load as a theme stylesheet so it works with child themes and FSE |
| `filemtime()` for cache busting | Ensures browsers always load updated CSS after regeneration |
