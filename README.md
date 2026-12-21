# Devfolio: free WordPress block theme for developer and freelancer portfolios

**Devfolio** is a free, open-source WordPress block theme for developers, freelancers and small agencies that lets you build a portfolio or studio site in the Site Editor with ready-made section patterns. It is built by [Muhammad Asim Saleem](https://www.asimsaleem.dev).

```bash
wp theme install https://github.com/asimcreative/devfolio-block-theme/archive/refs/heads/main.zip --activate
```

[![CI](https://github.com/asimcreative/devfolio-block-theme/actions/workflows/ci.yml/badge.svg)](https://github.com/asimcreative/devfolio-block-theme/actions/workflows/ci.yml)

It is dark by default, with an emerald accent, sharp type and a code window in the hero. It also ships three more style variations and fourteen section patterns. No page builder or extra plugins, and no fonts or scripts loaded from third-party servers. The theme is just blocks, `theme.json` and one small stylesheet.

![Devfolio WordPress block theme front page: dark portfolio hero with a code window and emerald accent](screenshot.png)

## Features

- **Full Site Editing.** Every template, header and footer can be edited visually in *Appearance → Editor*.
- **Dark by default** (`#030807` with an emerald `#00dca0` accent), plus **Light**, **Midnight Blue** and **Sand** style variations.
- **14 section patterns** for portfolios and agencies: hero, client logos, services, featured projects, tech stack, stats, about with timeline, process, testimonials, pricing, FAQ, call to action, contact and a latest-posts grid. There is also a one-click **full home page** pattern.
- **Developer touches:** a code-window block style, a `~/` prompt site title, monospace eyebrows and badges, and checklist lists.
- **Fluid typography and spacing scales**, set up in `theme.json` v3.
- **Bundled variable fonts** (Plus Jakarta Sans, Inter and JetBrains Mono) served from your own site. Nothing is loaded from Google Fonts.
- **Accessible:** WCAG AA contrast is checked automatically for every palette. The theme also has visible focus rings, a skip link, one `h1` per page and support for `prefers-reduced-motion`.
- **Original artwork only.** Project previews are hand-made SVG illustrations, with no stock photos.
- **Lightweight:** one small stylesheet, inlined by WordPress, and **zero JavaScript** from the theme.
- **Translation ready.** Every pattern string uses the `devfolio` text domain and is escaped.

## Preview

| Desktop | Mobile |
| --- | --- |
| ![Desktop preview](docs/preview-desktop.png) | ![Mobile preview](docs/preview-mobile.png) |

Style variations:

| Default (dark) | Light | Midnight Blue | Sand |
| --- | --- | --- | --- |
| ![Default](docs/variation-default.png) | ![Light](docs/variation-light.png) | ![Midnight Blue](docs/variation-midnight-blue.png) | ![Sand](docs/variation-sand.png) |

## Requirements

- WordPress 6.6 or newer (tested up to 7.2, see the notes below)
- PHP 7.4 or newer

## Installation

1. Download the latest release zip from the [Releases page](https://github.com/asimcreative/devfolio-block-theme/releases), or use **Code → Download ZIP**. If you use the GitHub "Download ZIP" button, rename the folder inside the zip to `devfolio` before uploading.
2. In WordPress, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose the zip, click **Install Now**, then **Activate**.

Or with WP-CLI:

```bash
wp theme install https://github.com/asimcreative/devfolio-block-theme/archive/refs/heads/main.zip --activate
```

## Setting up your front page

As soon as you activate the theme, the **Front Page** template shows a complete portfolio layout made from the theme's patterns. To make it yours:

1. Go to **Appearance → Editor → Templates → Front Page**.
2. Click any text to edit it. Reorder, duplicate or remove whole sections from the **List View**.
3. Use the **+** inserter and open **Patterns → Devfolio** to add more sections.
4. Click **Save**.

Prefer to manage the front page as a normal page?

1. Create a new page. The pattern picker offers **Developer portfolio home page**. Pick it, or insert sections one by one.
2. In the page settings, choose the **Landing page (no title)** template.
3. In **Settings → Reading**, set *Your homepage displays* to **A static page** and select your page.
4. Open **Appearance → Editor → Templates → Front Page** and replace its sections with a single **Content** (Post Content) block. WordPress always uses the Front Page template for the homepage, so this lets your page's content show through.

The navigation links to the front page sections by their anchors (`#work`, `#services`, `#about`, `#writing` and `#contact`). If you remove a section, update the menu in the header.

## Customising

- **Colours, fonts and spacing:** *Appearance → Editor → Styles*. Switch between the style variations there or fine-tune your own.
- **Header and footer:** *Appearance → Editor → Patterns → Template Parts*. The footer, including the credit line, is a normal editable pattern.
- **Block styles** added by the theme. Select a block and open the **Styles** panel:

| Block | Styles |
| --- | --- |
| Group | Card, Card (highlighted), Code window, Grid backdrop, Timeline |
| Paragraph | Eyebrow, Badge, Status, Avatar initials |
| Heading | Gradient text |
| List | Checklist |
| Image | Framed |
| Site Title | Prompt |

## Style variations

| Variation | Background | Accent | Character |
| --- | --- | --- | --- |
| Default | `#030807` | `#00dca0` | Near-black with emerald, the signature look |
| Light | `#f7faf9` | `#007a5c` | Clean, airy, emerald on white |
| Midnight Blue | `#060b1a` | `#7aa2ff` | Deep navy with periwinkle accents |
| Sand | `#f5efe4` | `#9a4a17` | Warm paper tones, terracotta accent, pill buttons |

All variations share the same palette slugs, so patterns look right in every variation.

## Templates and patterns

**Templates:** `index`, `home`, `front-page`, `single`, `page`, `archive`, `search`, `404` and the custom `page-landing` (no title, full width).

**Template parts:** `header`, `footer`.

**Patterns** (`/patterns`):

| Pattern | Slug |
| --- | --- |
| Hero: developer intro | `devfolio/hero` |
| Client logos | `devfolio/client-logos` |
| Services grid | `devfolio/services` |
| Featured projects | `devfolio/featured-projects` |
| Tech stack | `devfolio/tech-stack` |
| Stats counters | `devfolio/stats` |
| About with timeline | `devfolio/about-timeline` |
| Process steps | `devfolio/process` |
| Testimonials | `devfolio/testimonials` |
| Pricing tiers | `devfolio/pricing` |
| FAQ (Details block) | `devfolio/faq` |
| Call to action | `devfolio/cta` |
| Contact (mailto, no form plugin) | `devfolio/contact` |
| Latest posts grid | `devfolio/posts-grid` |
| Developer portfolio home page | `devfolio/page-home` |
| Header / Footer | `devfolio/header`, `devfolio/footer` |

Patterns whose slug starts with `devfolio/hidden-` hold the text used by templates, such as the 404 page, empty search results and comments, so those strings stay translatable. They do not appear in the inserter.

## Developer notes

```
devfolio-block-theme/
├── assets/
│   ├── css/theme.css         # focus rings, sticky header, block styles, motion
│   ├── fonts/                # variable WOFF2 files + OFL licences
│   └── images/               # original SVG illustrations
├── parts/                    # header.html, footer.html (load patterns)
├── patterns/                 # PHP pattern files with headers
├── styles/                   # light, midnight-blue, sand variations
├── templates/                # block templates
├── tests/run.js              # npm test
├── functions.php             # pattern categories, block styles, editor styles
├── theme.json                # design tokens and global styles (schema v3)
└── style.css                 # theme header
```

- `functions.php` stays small. It registers two pattern categories, the block styles above and the editor stylesheet. It also enqueues `assets/css/theme.css`, which WordPress inlines.
- Section anchors (`id` attributes) let the header navigation scroll to each section. `scroll-margin-top` keeps headings clear of the sticky header.
- Run the checks:

```bash
npm test
```

The checks have no dependencies. They verify:

- `theme.json` and every style variation use schema version 3.
- Every pattern has `Title`, `Slug` and `Categories` headers, and every slug is unique and prefixed `devfolio/`.
- Every referenced template part and pattern exists.
- Block comments are balanced and their JSON is valid.
- Every translation call uses the `devfolio` text domain.
- The bundled fonts and their licences are present.
- Each palette meets WCAG AA contrast.
- Every PHP file passes `php -l` (when PHP is installed).

- To build an installable zip without the development files:

```bash
git archive --format=zip --prefix=devfolio/ -o devfolio.zip HEAD
```

- `screenshot.png` and the previews in `docs/` are rendered from a live install: `npm install --no-save playwright-core && npm run screenshot -- http://your-site.test` (uses your installed Google Chrome).

### Notes on WordPress versions

`theme.json` uses schema version 3, which WordPress introduced in 6.6, so that is the oldest version the theme asks for. WordPress 6.5 does not know the v3-only settings used here, such as disabling the default font and spacing sizes. WordPress reads `Requires at least` from `style.css` and does not install or activate the theme on an older version.

## FAQ

### Is Devfolio free?

Yes. Devfolio is free and open source under the GNU General Public License v2 or later, and it needs no paid plugins.

### Which WordPress and PHP versions does Devfolio support?

It needs WordPress 6.6 or newer, because `theme.json` uses schema version 3, and PHP 7.4 or newer. It is tested up to WordPress 7.2.

### Do I need a page builder or any plugins?

No. Every template, header, footer and section is made of core blocks that you edit in Appearance > Editor, and the theme adds no JavaScript of its own.

### Does Devfolio load Google Fonts?

No. Plus Jakarta Sans, Inter and JetBrains Mono are bundled as variable WOFF2 files and served from your own site.

### How do I edit the front page?

Go to Appearance > Editor > Templates > Front Page. Every section is made of regular blocks you can edit, reorder or remove, and more sections are in the inserter under Patterns > Devfolio.

### How do I switch to the light design?

Go to Appearance > Editor > Styles and choose the Light, Midnight Blue or Sand style variation.

## Credits

- **Plus Jakarta Sans** by Tokotype: [github.com/tokotype/PlusJakartaSans](https://github.com/tokotype/PlusJakartaSans). SIL Open Font License 1.1.
- **Inter** by Rasmus Andersson and the Inter Project Authors: [github.com/rsms/inter](https://github.com/rsms/inter). SIL Open Font License 1.1.
- **JetBrains Mono** by JetBrains: [github.com/JetBrains/JetBrainsMono](https://github.com/JetBrains/JetBrainsMono). SIL Open Font License 1.1.
- Illustrations in `assets/images/` were made for this theme and are released under the same license as the theme.

Licence texts for each font are in `assets/fonts/*/OFL.txt`.

## Contributing

Issues and pull requests are welcome. Please run `npm test` before opening a pull request, and check your changes in both the default and the Light variation.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

Devfolio is free software, released under the [GNU General Public License v2 or later](LICENSE).

Built by [Muhammad Asim Saleem](https://www.asimsaleem.dev). If Devfolio helps you ship your site, consider giving the repository a star.
