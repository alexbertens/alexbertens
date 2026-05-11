(function () {
    'use strict';

    if (typeof window.btxDesignSystemData === 'undefined') {
        return;
    }

    var data = window.btxDesignSystemData;
    var app = document.getElementById('btx-design-system-app');
    if (!app) return;

    var state = {
        settings: deepClone(data.settings || data.defaults),
    };
    ensureShape(state.settings, data.defaults);

    var simulatedWidth = 1280;

    /* ---------------------------------------------------------------------
     * Helpers
     * ------------------------------------------------------------------- */

    function deepClone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function ensureShape(s, defaults) {
        Object.keys(defaults).forEach(function (k) {
            if (s[k] === undefined || s[k] === null) {
                s[k] = deepClone(defaults[k]);
            } else if (typeof defaults[k] === 'object' && !Array.isArray(defaults[k])) {
                ensureShape(s[k], defaults[k]);
            }
        });
    }

    function debounce(fn, delay) {
        var t;
        return function () {
            var ctx = this, args = arguments;
            clearTimeout(t);
            t = setTimeout(function () { fn.apply(ctx, args); }, delay);
        };
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function escapeAttr(str) { return escapeHtml(str); }

    function num(val, fallback) {
        var n = parseFloat(val);
        return isNaN(n) ? fallback : n;
    }

    function getClamp(minSize, maxSize, minVp, maxVp) {
        // Assumes browser default 1rem = 16px (no 62.5% root trick).
        var REM = 16;
        var minRem = minSize / REM;
        var maxRem = maxSize / REM;
        if (Math.abs(minSize - maxSize) < 0.0001) {
            return minRem.toFixed(4) + 'rem';
        }
        var slope = (maxSize - minSize) / (maxVp - minVp);
        var yIntersect = (-1 * minVp * slope) + minSize;
        return 'clamp(' + minRem.toFixed(4) + 'rem, ' +
            (yIntersect / REM).toFixed(4) + 'rem + ' +
            (slope * 100).toFixed(4) + 'vw, ' +
            maxRem.toFixed(4) + 'rem)';
    }

    /* ---------------------------------------------------------------------
     * Render
     * ------------------------------------------------------------------- */

    function fontOptions(selected) {
        var opts = '<option value="system-ui"' + (selected === 'system-ui' ? ' selected' : '') + '>System UI</option>';
        (data.availableFonts || []).forEach(function (f) {
            opts += '<option value="' + escapeAttr(f.name) + '"' + (selected === f.name ? ' selected' : '') + '>' + escapeHtml(f.name) + '</option>';
        });
        return opts;
    }

    function colorRowsHtml() {
        var html = '';
        Object.keys(state.settings.colors).forEach(function (key) {
            var val = state.settings.colors[key];
            html += '<div class="btx-ds-color-row" data-color-key="' + escapeAttr(key) + '">' +
                '<input type="text" class="btx-ds-color-key" value="' + escapeAttr(key) + '" data-action="rename-color" />' +
                '<input type="text" class="btx-ds-color-value" value="' + escapeAttr(val) + '" data-action="edit-color" />' +
                '<span class="btx-ds-swatch" style="background:' + escapeAttr(val) + '"></span>' +
                '<button type="button" class="btx-ds-color-remove" data-action="remove-color" aria-label="Remove">×</button>' +
                '</div>';
        });
        return html;
    }

    function render() {
        var s = state.settings;
        var html = '<div class="btx-ds-form"><div class="btx-ds-layout"><div class="btx-ds-controls">';

        // Global
        html += '<div class="btx-ds-section"><h2>Global</h2>' +
            '<p class="description">The CSS variable prefix is exported into your stylesheet (e.g. <code>--' + escapeHtml(s.prefix) + '-primary</code>). Pick something short and site-specific.</p>' +
            '<div class="btx-ds-control"><label for="btx-ds-prefix">CSS variable prefix</label>' +
            '<input type="text" id="btx-ds-prefix" value="' + escapeAttr(s.prefix) + '" /></div>' +
            '<div class="btx-ds-grid">' +
            '<div class="btx-ds-control"><label>Min viewport (px)</label><input type="number" min="200" data-section="viewports" data-key="min" value="' + s.viewports.min + '" /></div>' +
            '<div class="btx-ds-control"><label>Max viewport (px)</label><input type="number" min="600" data-section="viewports" data-key="max" value="' + s.viewports.max + '" /></div>' +
            '</div>' +
            '</div>';

        // Colors
        html += '<div class="btx-ds-section"><h2>Colors</h2>' +
            '<p class="description">Use OKLCH for best results. 11 shades (50–950) are auto-generated for each color.</p>' +
            '<div id="btx-ds-colors">' + colorRowsHtml() + '</div>' +
            '<button type="button" class="button btx-ds-add-color" data-action="add-color">+ Add color</button>' +
            '</div>';

        // Typography
        html += '<div class="btx-ds-section"><h2>Typography</h2>' +
            '<div class="btx-ds-subsection"><h3>Body / small text</h3>' +
            '<div class="btx-ds-grid">' +
            '<div class="btx-ds-control"><label>Body font</label><select data-section="typography" data-key="font_body">' + fontOptions(s.typography.font_body) + '</select></div>' +
            '<div class="btx-ds-control"></div>' +
            '<div class="btx-ds-control"><label>Base size — mobile (px)</label><input type="number" step="1" data-section="typography" data-key="base_min" value="' + s.typography.base_min + '" /></div>' +
            '<div class="btx-ds-control"><label>Base size — desktop (px)</label><input type="number" step="1" data-section="typography" data-key="base_max" value="' + s.typography.base_max + '" /></div>' +
            '<div class="btx-ds-control"><label>Scale ratio — mobile</label><input type="number" step="0.01" data-section="typography" data-key="scale_min" value="' + s.typography.scale_min + '" /></div>' +
            '<div class="btx-ds-control"><label>Scale ratio — desktop</label><input type="number" step="0.01" data-section="typography" data-key="scale_max" value="' + s.typography.scale_max + '" /></div>' +
            '</div></div>' +
            '<div class="btx-ds-subsection"><h3>Headings</h3>' +
            '<div class="btx-ds-grid">' +
            '<div class="btx-ds-control"><label>Heading font</label><select data-section="typography" data-key="font_heading">' + fontOptions(s.typography.font_heading) + '</select></div>' +
            '<div class="btx-ds-control"></div>' +
            '<div class="btx-ds-control"><label>Base size — mobile (px)</label><input type="number" step="1" data-section="typography" data-key="heading_base_min" value="' + s.typography.heading_base_min + '" /></div>' +
            '<div class="btx-ds-control"><label>Base size — desktop (px)</label><input type="number" step="1" data-section="typography" data-key="heading_base_max" value="' + s.typography.heading_base_max + '" /></div>' +
            '<div class="btx-ds-control"><label>Scale ratio — mobile</label><input type="number" step="0.01" data-section="typography" data-key="heading_scale_min" value="' + s.typography.heading_scale_min + '" /></div>' +
            '<div class="btx-ds-control"><label>Scale ratio — desktop</label><input type="number" step="0.01" data-section="typography" data-key="heading_scale_max" value="' + s.typography.heading_scale_max + '" /></div>' +
            '</div></div>' +
            '</div>';

        // Spacing & radius
        html += '<div class="btx-ds-section"><h2>Spacing &amp; radius</h2>' +
            '<div class="btx-ds-subsection"><h3>Spacing base</h3><div class="btx-ds-grid">' +
            '<div class="btx-ds-control"><label>Mobile (px)</label><input type="number" step="1" data-section="spacing" data-key="base_min" value="' + s.spacing.base_min + '" /></div>' +
            '<div class="btx-ds-control"><label>Desktop (px)</label><input type="number" step="1" data-section="spacing" data-key="base_max" value="' + s.spacing.base_max + '" /></div>' +
            '</div></div>' +
            '<div class="btx-ds-subsection"><h3>Radius base</h3><div class="btx-ds-grid">' +
            '<div class="btx-ds-control"><label>Mobile (px)</label><input type="number" step="1" data-section="radius" data-key="base_min" value="' + s.radius.base_min + '" /></div>' +
            '<div class="btx-ds-control"><label>Desktop (px)</label><input type="number" step="1" data-section="radius" data-key="base_max" value="' + s.radius.base_max + '" /></div>' +
            '</div></div>' +
            '<div class="btx-ds-subsection"><h3>Layout</h3><div class="btx-ds-grid">' +
            '<div class="btx-ds-control"><label>Container max (px)</label><input type="number" step="1" data-section="layout" data-key="max" value="' + s.layout.max + '" /></div>' +
            '<div class="btx-ds-control"><label>Text max (px)</label><input type="number" step="1" data-section="layout" data-key="text" value="' + s.layout.text + '" /></div>' +
            '</div></div>' +
            '</div>';

        // Shadows
        html += '<div class="btx-ds-section"><h2>Shadows</h2><div class="btx-ds-grid">';
        ['sm', 'md', 'lg', 'xl'].forEach(function (k) {
            html += '<div class="btx-ds-control" style="grid-column:span 2"><label>shadow-' + k + '</label><input type="text" data-section="shadows" data-key="' + k + '" value="' + escapeAttr(s.shadows[k]) + '" /></div>';
        });
        html += '</div></div>';

        // Motion
        html += '<div class="btx-ds-section"><h2>Motion</h2><div class="btx-ds-grid">';
        Object.keys(s.motion).forEach(function (k) {
            html += '<div class="btx-ds-control"><label>' + escapeHtml(k.replace(/_/g, '-')) + '</label><input type="text" data-section="motion" data-key="' + k + '" value="' + escapeAttr(s.motion[k]) + '" /></div>';
        });
        html += '</div></div>';

        html += '</div>'; // /controls

        // Preview pane
        html += '<aside class="btx-ds-preview">' +
            '<div class="btx-ds-preview-toolbar">' +
            '<label for="btx-ds-vp-sim">Preview width:</label>' +
            '<input type="range" id="btx-ds-vp-sim" min="320" max="1600" step="10" value="' + simulatedWidth + '" />' +
            '<span id="btx-ds-vp-label">' + simulatedWidth + 'px</span>' +
            '</div>' +
            '<div class="btx-ds-iframe-wrap" id="btx-ds-iframe-wrap" style="width:' + Math.min(simulatedWidth, 480) + 'px">' +
            '<iframe id="btx-ds-preview-iframe" title="Live preview"></iframe>' +
            '</div>' +
            '</aside>';

        html += '</div>'; // /layout

        // Save bar
        html += '<div id="btx-ds-save-bar">' +
            '<button type="button" class="button button-primary button-large" id="btx-ds-save">Save</button>' +
            '<span id="btx-ds-save-status"></span>' +
            '<span class="btx-ds-output-info">Tokens flow into <code>theme.json</code> at runtime; the block editor and front end pick them up automatically.</span>' +
            '</div>';

        html += '</div>'; // /form

        app.innerHTML = html;
        attachEvents();
        initPreviewIframe();
        sizePreview();
    }

    /* ---------------------------------------------------------------------
     * Live CSS generation (mirrors PHP)
     * ------------------------------------------------------------------- */

    function generateLiveCSS() {
        var s = state.settings;
        var prefix = s.prefix || 'ds';
        var vpMin = num(s.viewports.min, 375);
        var vpMax = num(s.viewports.max, 1440);
        var css = ':root {\n';

        var shades = {
            50: ['white', 95], 100: ['white', 90], 200: ['white', 80], 300: ['white', 60], 400: ['white', 30],
            600: ['black', 20], 700: ['black', 40], 800: ['black', 60], 900: ['black', 80], 950: ['black', 90]
        };

        Object.keys(s.colors).forEach(function (key) {
            var slug = key.replace(/_/g, '-').toLowerCase();
            var val = s.colors[key];
            css += '  --' + prefix + '-' + slug + ': ' + val + ';\n';
            Object.keys(shades).forEach(function (shade) {
                var pair = shades[shade];
                css += '  --' + prefix + '-' + slug + '-' + shade + ': color-mix(in oklch, var(--' + prefix + '-' + slug + '), ' + pair[0] + ' ' + pair[1] + '%);\n';
            });
            css += '  --' + prefix + '-' + slug + '-500: var(--' + prefix + '-' + slug + ');\n';
        });

        // fonts
        var head = s.typography.font_heading === 'system-ui' ? 'system-ui, sans-serif' : "'" + s.typography.font_heading + "', system-ui, sans-serif";
        var body = s.typography.font_body === 'system-ui' ? 'system-ui, sans-serif' : "'" + s.typography.font_body + "', system-ui, sans-serif";
        css += '  --' + prefix + '-font-heading: ' + head + ';\n';
        css += '  --' + prefix + '-font-body: ' + body + ';\n';

        // type sizes — must match PHP type_steps() in inc/design-system.php
        // Slugs with digit-letter MUST be kebab-cased (4-xl, 5-xl) because
        // WP normalizes preset slugs the same way.
        var typeSteps = { xs: -2, sm: -1, base: 0, lg: 1, xl: 2, xxl: 3, xxxl: 4, '4-xl': 5, '5-xl': 6 };
        Object.keys(typeSteps).forEach(function (step) {
            var p = typeSteps[step];
            var bm, bx, sm, sx;
            if (p > 1) {
                bm = num(s.typography.heading_base_min, 16);
                bx = num(s.typography.heading_base_max, 20);
                sm = num(s.typography.heading_scale_min, 1.2);
                sx = num(s.typography.heading_scale_max, 1.333);
            } else {
                bm = num(s.typography.base_min, 16);
                bx = num(s.typography.base_max, 20);
                sm = num(s.typography.scale_min, 1.2);
                sx = num(s.typography.scale_max, 1.25);
            }
            var min = bm * Math.pow(sm, p);
            var max = bx * Math.pow(sx, p);
            css += '  --' + prefix + '-font-size-' + step + ': ' + getClamp(min, max, vpMin, vpMax) + ';\n';
        });

        // spacing
        var spaceSteps = { xs: 0.5, sm: 0.75, md: 1, lg: 1.5, xl: 2, xxl: 3, section: 5 };
        var spMin = num(s.spacing.base_min, 14);
        var spMax = num(s.spacing.base_max, 20);
        Object.keys(spaceSteps).forEach(function (step) {
            var m = spaceSteps[step];
            css += '  --' + prefix + '-space-' + step + ': ' + getClamp(spMin * m, spMax * m, vpMin, vpMax) + ';\n';
        });

        // radius
        var radiusSteps = { xs: 0.2, sm: 0.4, md: 0.6, lg: 0.8, xl: 1, '2xl': 1.2, '3xl': 1.4, '4xl': 1.6 };
        var rdMin = num(s.radius.base_min, 4);
        var rdMax = num(s.radius.base_max, 10);
        var ratio = rdMax > 0 ? rdMin / rdMax : 1;
        Object.keys(radiusSteps).forEach(function (step) {
            var m = radiusSteps[step];
            var maxV = rdMax * m;
            var minV = maxV * ratio;
            css += '  --' + prefix + '-radius-' + step + ': ' + getClamp(minV, maxV, vpMin, vpMax) + ';\n';
        });

        // shadows
        Object.keys(s.shadows).forEach(function (k) {
            css += '  --' + prefix + '-shadow-' + k + ': ' + s.shadows[k] + ';\n';
        });

        // motion
        Object.keys(s.motion).forEach(function (k) {
            css += '  --' + prefix + '-motion-' + k.replace(/_/g, '-') + ': ' + s.motion[k] + ';\n';
        });

        css += '  --' + prefix + '-layout-max: ' + num(s.layout.max, 1440) + 'px;\n';
        css += '  --' + prefix + '-layout-text: ' + num(s.layout.text, 800) + 'px;\n';
        css += '}\n';
        return css;
    }

    /* ---------------------------------------------------------------------
     * Preview iframe
     * ------------------------------------------------------------------- */

    function buildPreviewHtml() {
        var s = state.settings;
        var prefix = s.prefix || 'ds';
        var liveCss = generateLiveCSS();

        var typeRows = '';
        ['5-xl', '4-xl', 'xxxl', 'xxl', 'xl', 'lg', 'base', 'sm', 'xs'].forEach(function (step) {
            var family = (step === '5-xl' || step === '4-xl' || step === 'xxxl' || step === 'xxl' || step === 'xl') ? 'heading' : 'body';
            typeRows += '<div class="row"><span class="label">' + step + '</span>' +
                '<span class="sample" style="font-size:var(--' + prefix + '-font-size-' + step + ');font-family:var(--' + prefix + '-font-' + family + ')">The quick brown fox</span></div>';
        });

        var colorBlocks = '';
        Object.keys(s.colors).forEach(function (key) {
            var slug = key.replace(/_/g, '-').toLowerCase();
            var swatches = '<div class="sw" style="background:var(--' + prefix + '-' + slug + ')" title="base"></div>';
            [50, 100, 200, 300, 400, 600, 700, 800, 900, 950].forEach(function (sh) {
                swatches += '<div class="sw" style="background:var(--' + prefix + '-' + slug + '-' + sh + ')" title="' + sh + '"></div>';
            });
            colorBlocks += '<div class="color-row"><span class="color-name">' + escapeHtml(key) + '</span><div class="swatches">' + swatches + '</div></div>';
        });

        var spaceBars = '';
        ['xs', 'sm', 'md', 'lg', 'xl', 'xxl'].forEach(function (k) {
            spaceBars += '<div class="space-row"><span class="label">space-' + k + '</span><div class="bar" style="width:var(--' + prefix + '-space-' + k + ')"></div></div>';
        });

        var radiusBlocks = '';
        ['sm', 'md', 'lg', 'xl', '2xl'].forEach(function (k) {
            radiusBlocks += '<div class="rb" style="border-radius:var(--' + prefix + '-radius-' + k + ')">' + k + '</div>';
        });

        return '<!doctype html><html><head><meta charset="utf-8"><style id="btx-live">' + liveCss + '</style>' +
            '<style>' +
            'body{margin:0;padding:16px;font-family:var(--' + prefix + '-font-body);color:var(--' + prefix + '-text-primary,#222);background:#fff;font-size:1rem}' +
            'h3{font-size:12px;text-transform:uppercase;letter-spacing:0.05em;color:#888;margin:24px 0 8px;font-family:system-ui}' +
            'h3:first-child{margin-top:0}' +
            '.row{display:flex;align-items:baseline;gap:12px;padding:6px 0;border-bottom:1px solid #f0f0f0}' +
            '.label{font-family:system-ui;font-size:11px;color:#888;flex:0 0 50px}' +
            '.sample{line-height:1.2;font-weight:600}' +
            '.color-row{display:flex;align-items:center;gap:12px;margin-bottom:8px}' +
            '.color-name{font-family:system-ui;font-size:12px;flex:0 0 110px;color:#444}' +
            '.swatches{display:flex;gap:2px;flex:1}' +
            '.sw{flex:1;height:28px;border:1px solid rgba(0,0,0,0.05)}' +
            '.space-row{display:flex;align-items:center;gap:12px;margin-bottom:6px}' +
            '.space-row .label{flex:0 0 90px}' +
            '.bar{height:14px;background:var(--' + prefix + '-primary,#3b6cf0);border-radius:2px}' +
            '.radius-grid{display:flex;gap:10px;flex-wrap:wrap}' +
            '.rb{width:80px;height:80px;background:var(--' + prefix + '-primary-100,#e6ecff);border:1px solid var(--' + prefix + '-primary-300,#bcd);display:flex;align-items:center;justify-content:center;font-family:system-ui;font-size:11px;color:#444}' +
            '</style></head><body>' +
            '<h3>Typography</h3>' + typeRows +
            '<h3>Colors</h3>' + colorBlocks +
            '<h3>Spacing</h3>' + spaceBars +
            '<h3>Radius</h3><div class="radius-grid">' + radiusBlocks + '</div>' +
            '</body></html>';
    }

    function initPreviewIframe() {
        var iframe = document.getElementById('btx-ds-preview-iframe');
        if (!iframe) return;
        var doc = iframe.contentDocument;
        doc.open();
        doc.write(buildPreviewHtml());
        doc.close();
    }

    function updatePreview() {
        var iframe = document.getElementById('btx-ds-preview-iframe');
        if (!iframe || !iframe.contentDocument) return;
        var styleEl = iframe.contentDocument.getElementById('btx-live');
        if (!styleEl) {
            initPreviewIframe();
            return;
        }
        styleEl.textContent = generateLiveCSS();
    }

    function sizePreview() {
        var wrap = document.getElementById('btx-ds-iframe-wrap');
        if (!wrap) return;
        var max = wrap.parentElement.clientWidth - 32;
        var w = Math.min(simulatedWidth, max);
        wrap.style.width = w + 'px';
    }

    /* ---------------------------------------------------------------------
     * Events
     * ------------------------------------------------------------------- */

    function attachEvents() {
        var debouncedRender = debounce(render, 250);

        app.addEventListener('input', function (e) {
            var t = e.target;
            if (!t) return;

            if (t.id === 'btx-ds-prefix') {
                var v = t.value.replace(/[^a-z0-9_-]/gi, '').toLowerCase();
                if (v !== t.value) t.value = v;
                state.settings.prefix = v || 'ds';
                updatePreview();
                return;
            }

            var section = t.getAttribute('data-section');
            var key = t.getAttribute('data-key');
            if (section && key) {
                if (!state.settings[section]) state.settings[section] = {};
                if (t.type === 'number') {
                    state.settings[section][key] = parseFloat(t.value) || 0;
                } else {
                    state.settings[section][key] = t.value;
                }
                updatePreview();
                return;
            }

            var action = t.getAttribute('data-action');
            if (action === 'edit-color') {
                var row = t.closest('.btx-ds-color-row');
                var k = row && row.getAttribute('data-color-key');
                if (k) {
                    state.settings.colors[k] = t.value;
                    var sw = row.querySelector('.btx-ds-swatch');
                    if (sw) sw.style.background = t.value;
                    updatePreview();
                }
            }
        });

        app.addEventListener('change', function (e) {
            var t = e.target;
            if (t.id === 'btx-ds-vp-sim') {
                simulatedWidth = parseInt(t.value, 10) || 1280;
                document.getElementById('btx-ds-vp-label').textContent = simulatedWidth + 'px';
                sizePreview();
            }
        });

        app.addEventListener('blur', function (e) {
            var t = e.target;
            if (!t) return;
            var action = t.getAttribute && t.getAttribute('data-action');
            if (action === 'rename-color') {
                var row = t.closest('.btx-ds-color-row');
                var oldKey = row && row.getAttribute('data-color-key');
                var newKey = (t.value || '').replace(/[^a-z0-9_-]/gi, '').toLowerCase();
                if (!oldKey || !newKey || oldKey === newKey) {
                    if (oldKey) t.value = oldKey;
                    return;
                }
                if (state.settings.colors[newKey]) {
                    t.value = oldKey;
                    return;
                }
                var ordered = {};
                Object.keys(state.settings.colors).forEach(function (k) {
                    ordered[k === oldKey ? newKey : k] = state.settings.colors[k];
                });
                state.settings.colors = ordered;
                debouncedRender();
                updatePreview();
            }
        }, true);

        app.addEventListener('click', function (e) {
            var t = e.target;
            var action = t.getAttribute && t.getAttribute('data-action');
            if (action === 'remove-color') {
                var row = t.closest('.btx-ds-color-row');
                var k = row && row.getAttribute('data-color-key');
                if (k && state.settings.colors[k] !== undefined) {
                    delete state.settings.colors[k];
                    render();
                    updatePreview();
                }
                return;
            }
            if (action === 'add-color') {
                var i = 1;
                while (state.settings.colors['color_' + i]) i++;
                state.settings.colors['color_' + i] = 'oklch(60% 0.15 200)';
                render();
                updatePreview();
                return;
            }
            if (t.id === 'btx-ds-save') {
                saveSettings();
            }
        });

        window.addEventListener('resize', sizePreview);
    }

    /* ---------------------------------------------------------------------
     * Save
     * ------------------------------------------------------------------- */

    function saveSettings() {
        var btn = document.getElementById('btx-ds-save');
        var status = document.getElementById('btx-ds-save-status');
        if (btn) btn.disabled = true;
        status.className = '';
        status.textContent = 'Saving…';

        var body = new URLSearchParams();
        body.append('action', data.ajaxAction);
        body.append('nonce', data.nonce);
        body.append('settings', JSON.stringify(state.settings));

        fetch(data.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body.toString()
        }).then(function (r) {
            return r.json();
        }).then(function (json) {
            if (btn) btn.disabled = false;
            if (json && json.success) {
                status.className = 'is-success';
                status.textContent = (json.data && json.data.message) || 'Saved.';
                setTimeout(function () { status.textContent = ''; status.className = ''; }, 4000);
            } else {
                status.className = 'is-error';
                status.textContent = (json && json.data && json.data.message) || 'Error saving settings.';
            }
        }).catch(function (err) {
            if (btn) btn.disabled = false;
            status.className = 'is-error';
            status.textContent = 'Network error: ' + err.message;
        });
    }

    /* ---------------------------------------------------------------------
     * Boot
     * ------------------------------------------------------------------- */

    render();
})();
