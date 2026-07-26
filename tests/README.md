# Tests

## `standalone_logic_test.php`

Runs anywhere — no Joomla, no YOOtheme, no extensions beyond core PHP.

```bash
php tests/standalone_logic_test.php
```

Covers `BadgeHelper`: domain sanitising (including URL, port, scheme-relative and
injection input), language resolution and fallbacks, style normalisation, width
clamping, aspect ratio, the opt-in link, the `build()` contract, and the presence
of all 17 × 4 badge files plus the two element icons.

## `yootheme_render_test.php`

Integration test against the **real** YOOtheme Pro code base.

```bash
php tests/yootheme_render_test.php /path/to/yootheme_j_5.x.x.zip
php tests/yootheme_render_test.php /path/to/extracted/packages/tpl_template
# or: YOOTHEME_PACKAGE=/path/to/yootheme.zip php tests/yootheme_render_test.php
```

What it does:

1. Builds a throwaway site tree in the temp directory — `templates/yootheme`,
   `plugins/system/preferredsources_yootheme`, `media/plg_system_preferredsources_yootheme`.
2. Boots the genuine YOOtheme container (`Application`, `Config`, `View`, `Builder`).
3. Instantiates the real plugin class and calls `registerBuilderElements()` — once
   before the `Builder` is resolved (deferred extender, as on a live site) and once
   after (immediate extender, which throws if the callback returns a new instance).
4. Serialises the element type the way the customizer does, checking that
   `${url:…}` and `${builder.…}` references resolve.
5. Renders a real layout (`layout → section → row → column → element`) and asserts
   the produced markup, including builder-applied margin, alignment, id and class,
   element collapsing, and the `content` render context.

The Joomla platform package is deliberately not loaded; the two things it provides
— URL base and locale — are injected instead, so the test needs no Joomla install.

`unzip` is used when `ext-zip` is unavailable.

### CI

The YOOtheme Pro package is commercial and is not committed. The GitHub Actions
workflow runs this test only when the repository secret `YOOTHEME_PACKAGE_B64`
holds a base64-encoded copy of the package:

```bash
base64 -w0 yootheme_j_5.0.37.zip | gh secret set YOOTHEME_PACKAGE_B64
```

## Live checks

Automated tests cannot cover the customizer UI. On a real site verify:

- the element appears in the builder library under the **Bshumylo Extensions** group, with its icon;
- the badge renders in the customizer preview, not only on the front end;
- mapping **Domain** to a source field inside Grid / Dynamic Content works;
- `Automatic` style flips with the operating system's dark mode;
- the badge still renders after a YOOtheme cache clear.
