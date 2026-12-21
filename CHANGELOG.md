# Changelog

All notable changes to this theme are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the theme uses [Semantic Versioning](https://semver.org/).

## 1.0.2 - 2026-12-21

### Fixed

- Mobile menu: the open menu was squashed into the header bar, so only the first link was partly visible. The header's `backdrop-filter` made it the containing block of the fixed menu overlay; the blur now sits on a pseudo-element. The open menu also uses the theme's background and text colours instead of white, and has its padding back (WordPress ignores the padding when the root padding in `theme.json` is a unitless `0`). A new check in `npm test` covers all three.
- The theme now asks for WordPress 6.6 instead of 6.5. `theme.json` uses schema version 3, which WordPress reads since 6.6; on 6.5 settings such as turning off the default font and spacing sizes were ignored. `npm test` now checks that the headers in `style.css`, `readme.txt` and `package.json` agree with each other and with the schema version.

## 1.0.1 - 2026-12-16

### Added

- `CHANGELOG.md`, with the 1.0.0 entry written from the git history. The README links to it.

## 1.0.0 - 2026-12-16

First public release.

### Added

- Theme header, GPL-2.0-or-later licence and repository scaffolding (`.editorconfig`, `.gitattributes` with `export-ignore` for development files).
- `theme.json` (schema v3) design tokens: palette, fluid type scale, spacing scale and layout sizes; element and core block styles.
- Bundled Inter, Plus Jakarta Sans and JetBrains Mono variable fonts, served locally with their OFL licences.
- `assets/css/theme.css`: focus rings, sticky header, block styles and `prefers-reduced-motion` handling.
- `functions.php`: pattern categories, block styles (code window, eyebrow, badge, status, avatar initials, checklist and more) and editor styles.
- Header and footer template parts backed by editable patterns, with a call-to-action and a theme credit.
- Templates: index, home, single, page, archive, search, 404, front page and a landing page template.
- Section patterns: hero with code window, client logos, services grid, process steps, featured projects with original SVG illustrations, tech stack badges, stats counters, testimonials, pricing tiers, FAQ (Details block), call to action, mailto-based contact, latest posts query grid and about timeline.
- Front page composed from the section patterns, also offered as a page pattern.
- Hidden patterns for the 404 page, empty search results, the blog header and comments, so template text stays translatable.
- Style variations: Light (AA-contrast emerald accent), Midnight Blue and Sand. The default style is dark.
- Dependency-free `npm test` checks for `theme.json`, patterns, template and pattern references, block markup, text domain, fonts, palette contrast and `php -l`.
- WordPress.org style `readme.txt` with credits and licences, theme screenshot, preview images and README.

### Fixed (before the first release)

- Removed stylistic-set overrides that changed heading glyphs; muted footer list text.
- Removed the scroll-triggered card reveal, equalised card heights and closed the footer gap.
- Darkened the strong accent in Light and Sand so pressed buttons keep AA contrast.
- The header site title is a paragraph, so each page has one `h1`.
- Descenders stay visible on gradient headings.
