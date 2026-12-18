# Google Preferred Sources for YOOtheme Pro (Joomla! plugin)

[Українською](README.uk.md)

[![Release](https://img.shields.io/github/v/release/bshumylo/Google-Preferred-Sources-YOOtheme)](https://github.com/bshumylo/Google-Preferred-Sources-YOOtheme/releases/latest)
![Joomla](https://img.shields.io/badge/Joomla-5.x%20%7C%206.x-blue)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777bb4)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-green)](LICENSE)

A Joomla! 5 / 6 system plugin that adds a **Google "Preferred sources"** element to the [YOOtheme Pro](https://yootheme.com/page-builder) page builder. The badge links readers to the [Google source preferences tool](https://www.google.com/preferences/source) with your domain preselected, so they can mark your site as a preferred source in Google Search (Top Stories, AI Mode, AI Overviews).

Reference: [Google Search Central — Preferred sources](https://developers.google.com/search/docs/appearance/preferred-sources)

> Looking for a badge in plain `com_content` articles without YOOtheme Pro? Use the companion content plugin: [Joomla-Google-Preferred-Sources](https://github.com/bshumylo/Joomla-Google-Preferred-Sources). The two extensions are independent — see [Using both extensions](#using-both-extensions).

## Features

- Native YOOtheme Pro builder element, in its own **Bshumylo Extensions** group in the element library.
- Official Google badge images bundled for 17 languages (light and dark styles, retina `@2x` variants), selected automatically to match the page language with an English fallback.
- Automatic light/dark badge that follows the visitor's colour scheme (`prefers-color-scheme`), or a forced light/dark style.
- **Domain** field is dynamic-content enabled, so it can be mapped to a source field inside Grid, Slideshow or any Dynamic Content list.
- Width 80–676 px with explicit `width`/`height` attributes (338×106 aspect ratio) to avoid layout shift, plus `loading="lazy"` and `decoding="async"`.
- Standard builder options: text alignment (with breakpoint and fallback), margins, max width, block alignment, animation, visibility, and the full **Advanced** tab (source, ID, classes, attributes, custom CSS).
- Element collapses when a mapped domain is empty or unusable, so nothing renders for incomplete items.
- No external dependencies and no remote requests at runtime.
- Ships with `en-GB` and `uk-UA` translations for the Joomla side.

## Requirements

- Joomla! 5.0 or 6.x
- YOOtheme Pro 4.x / 5.x (developed and tested against 5.0.37)
- PHP 8.1+

Without YOOtheme Pro the plugin stays completely silent — no errors, no output.

## Installation

1. Download the latest `plg_system_preferredsources_yootheme-x.y.z.zip` from the [Releases](../../releases) page.
2. In the Joomla administrator go to **System → Install → Extensions** and upload the zip.
3. Go to **System → Manage → Plugins**, find **System - Preferred Sources for YOOtheme Pro** and enable it.
4. If the element does not show up right away, clear the YOOtheme cache (**System → Clear Cache**, or delete `templates/yootheme/cache`).

The plugin itself has no settings — everything is configured on the element.

## Updates

Joomla offers new releases in **System → Update → Extensions** (click **Check for Updates**). The release notes are available from the changelog button in **System → Manage → Extensions**. The update server is [`update.xml`](update.xml) and the notes come from [`changelog.xml`](changelog.xml), both served from this repository.

## Usage

In the YOOtheme Pro builder, add **Google Preferred Sources** from the **Bshumylo Extensions** group.

| Option | Default | Description |
| --- | --- | --- |
| Domain | *(empty)* | Domain preselected in the Google tool. Empty = current site domain. Supports dynamic content mapping. |
| Badge Language | Automatic | Match the page language, or pin one of the 17 available languages. |
| Badge Style | Automatic | Follows the visitor's dark/light mode, or forced light / dark artwork. |
| Badge Width | 240 | Display width in pixels, 80–676 (native artwork is 338 px wide). |
| Link Target | Open in a new window | Adds `target="_blank" rel="noopener noreferrer"`. |
| Image Alt | *(empty)* | Overrides the default alt text. Supports dynamic content mapping. |

Everything else — alignment, margins, max width, animation, visibility, ID, classes, custom CSS — comes from the builder's standard fields.

Full URLs are accepted in **Domain** and reduced to the hostname, so `https://example.com/news/1` becomes `example.com`.

### Dynamic content and collapsing

**Domain** left empty means "use the current site domain". A value that contains no hostname — a mapped field that is empty, or a relative URL such as the *Site → Page URL* source, which resolves to `/en/blog` — collapses the element instead: nothing is rendered, and the builder removes the surrounding empty column and row. This matches how the core Image element behaves with an unmapped image. If a mapped badge unexpectedly disappears, check that the source field actually carries a hostname; the mapping's **Search / Replace** filter can strip a path prefix when needed.

### Custom CSS hooks

The **Advanced → CSS** field prefixes these selectors automatically:

| Selector | Element |
| --- | --- |
| `.el-element` | the wrapper `<div>` |
| `.el-link` | the `<a>` around the badge |
| `.el-image` | the badge `<img>` |

The wrapper also carries a static `uk-preferredsource` class for site-wide styling.

## Using both extensions

`plg_content_preferredsources` and this plugin are fully independent — separate code, separate media, separate settings. If both are installed **and** the content plugin has an automatic position **and** your YOOtheme template maps the matching pseudo-field (*After Display Title* / *Before Display Content* / *After Display Content*), the badge can appear twice. Either set the content plugin's automatic position to *Do not display automatically*, or do not map that pseudo-field.

## Why a separate extension

Under a YOOtheme Pro article template the native `com_content` layouts are bypassed, so the content plugin's automatic positions (`onContentAfterTitle` / `onContentBeforeDisplay` / `onContentAfterDisplay`) only fire when the corresponding pseudo-field is mapped in the template. Placing the badge with a builder element is explicit, works on any page — not just articles — and supports dynamic content mapping.

## Development

```bash
# logic tests, no Joomla and no YOOtheme required
php tests/standalone_logic_test.php

# integration test against the real YOOtheme Pro code base
php tests/yootheme_render_test.php /path/to/yootheme_j_5.x.x.zip

# build the installable zip into dist/
bash build/build.sh          # or: pwsh build/build.ps1
```

Releases are automated: when a new `<version>` reaches `main` (with `update.xml` and `changelog.xml` bumped too), CI creates the `vX.Y.Z` tag and a GitHub release with the zip. Pushing a matching `vX.Y.Z` tag works as well.

The integration test unpacks the YOOtheme Pro package into a throwaway site tree, boots the genuine YOOtheme container, registers the element exactly the way the plugin does, and renders a real builder layout. See [tests/README.md](tests/README.md).

The YOOtheme Pro package is commercial and is not part of this repository. CI runs the integration test only when a `YOOTHEME_PACKAGE_B64` repository secret is present.

## Layout of the extension

```
preferredsources_yootheme.xml        manifest (type="plugin" group="system")
services/provider.php                DI service provider
src/Extension/…                      onAfterInitialise → Builder::addTypePath()
src/BadgeHelper.php                  pure badge logic, no framework dependencies
elements/preferredsource/            element.php + render/content templates
media/badges/<lang>/…                Google badge artwork, 17 languages
media/icons/…                        element icons for the builder library
language/{en-GB,uk-UA}/…             Joomla translations
```

## Trademarks

Google and the Google logo are trademarks of Google LLC. The badge artwork is provided by Google for site owners to promote the preferred-sources feature; it is bundled here unmodified. This project is not affiliated with, endorsed by, or sponsored by Google LLC or YOOtheme GmbH.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## Author

**Bohdan Shumylo** — [github.com/bshumylo](https://github.com/bshumylo)

## License

GNU General Public License v2.0 or later — see [LICENSE](LICENSE).

© 2026 Bohdan Shumylo
