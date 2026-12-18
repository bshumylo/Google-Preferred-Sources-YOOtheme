# Changelog

All notable changes to this project are documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-12-18

### Added

- Joomla update server (`update.xml`) and changelog (`changelog.xml`): updates are offered in
  **System → Update → Extensions** and release notes open from the changelog button in
  **System → Manage → Extensions**.
- CI checks: PHP matrix 8.1 / 8.3 / 8.4 and a release metadata consistency step (manifest,
  `update.xml`, `changelog.xml` and tag must agree on the version).

### Changed

- README (English and Ukrainian) restructured to the common layout; author and license
  block standardized in the manifest and README.
- Fixed the link to the companion content plugin (`Joomla-Google-Preferred-Sources`).
- Code review against Joomla 6.2: no deprecated or removed APIs found.
- Added the missing `\defined('_JEXEC') or die;` guard to the two element templates.

## [1.0.0] - 2026-07-26

### Added

- Initial release for Joomla! 5 / 6 with YOOtheme Pro 4.x / 5.x.
- **Google Preferred Sources** builder element registered from a system plugin via
  `YOOtheme\Application::extend(Builder::class)` on `onAfterInitialise`.
- Official Google "Preferred sources" badge bundled for 17 languages (light/dark, 1x/2x).
- Automatic badge language matching the page language, with English fallback and
  `he→iw`, `nb/nn→no`, `pt→pt-br` mappings.
- Automatic light/dark badge following the visitor's colour scheme
  (`prefers-color-scheme`), with forced light/dark options.
- Dynamic-content support on the **Domain** and **Image Alt** fields.
- Width 80–676 px with explicit `width`/`height` and `loading="lazy"` /
  `decoding="async"`. The reserved height follows the artwork per language
  (338×106 everywhere, 338×107 for English), so the badge causes no layout shift.
- Standard builder fields: text alignment with breakpoint and fallback, margins,
  max width, block alignment, animation, visibility and the full Advanced tab.
- Element collapses when the configured domain is unusable.
- `en-GB` and `uk-UA` translations.
- Standalone logic tests and a headless integration test that boots the real
  YOOtheme Pro container and renders a builder layout.
- Build scripts (`build.sh`, `build.ps1`) and a GitHub Actions CI/release workflow.
