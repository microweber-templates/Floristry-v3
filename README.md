# Floristry

Floristry — a standalone child of the Microweber **Base** template.

A warm, terracotta/sandy-orange florist theme (primary `#f4a261`, Jost typeface).
The home page (`resources/views/index.blade.php`) is a full standalone HTML
document that emits the Base layout skins the original Floristry template used,
wrapped in its own masthead and footer. All design tokens live in
`resources/assets/design-styles/design-vars.css`; identity CSS is scoped under
`body.Floristry` in `resources/assets/css/floristry.css`.

- Parent template: **Base** (`config/config.php`)
- Framework: Bootstrap 5 (`mw-framework.css`)
- Fonts: Jost
