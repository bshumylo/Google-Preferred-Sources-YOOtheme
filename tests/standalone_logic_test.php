<?php

/**
 * Standalone logic tests — run without Joomla and without YOOtheme Pro:
 *   php tests/standalone_logic_test.php
 *
 * Exercises BadgeHelper: domain sanitising, language resolution, style
 * normalisation, width clamping and aspect ratio, and the build() contract.
 *
 * @copyright  (C) 2026 Bohdan Shumylo
 * @license    GPL-2.0-or-later
 */

\define('_JEXEC', 1);

require __DIR__ . '/../src/BadgeHelper.php';

use Bshumylo\Plugin\System\PreferredsourcesYootheme\BadgeHelper;

$failures = 0;
$total    = 0;

/**
 * @param  mixed  $expected
 * @param  mixed  $actual
 */
function check(string $label, $expected, $actual): void
{
    global $failures, $total;

    $total++;

    if ($expected === $actual) {
        echo "  ok   {$label}\n";

        return;
    }

    $failures++;
    echo "  FAIL {$label}\n";
    echo '       expected: ' . var_export($expected, true) . "\n";
    echo '       actual:   ' . var_export($actual, true) . "\n";
}

echo "sanitizeDomain()\n";
check('plain domain', 'example.com', BadgeHelper::sanitizeDomain('example.com'));
check('uppercase', 'example.com', BadgeHelper::sanitizeDomain('Example.COM'));
check('whitespace', 'example.com', BadgeHelper::sanitizeDomain('  example.com  '));
check('https url', 'example.com', BadgeHelper::sanitizeDomain('https://example.com/news/1?a=b#c'));
check('scheme relative', 'example.com', BadgeHelper::sanitizeDomain('//example.com/x'));
check('port', 'example.com', BadgeHelper::sanitizeDomain('example.com:8443'));
check('subdomain', 'news.example.co.uk', BadgeHelper::sanitizeDomain('news.example.co.uk'));
check('hyphen', 'my-site.example', BadgeHelper::sanitizeDomain('my-site.example'));
check('localhost kept', 'localhost', BadgeHelper::sanitizeDomain('localhost'));
check('empty', '', BadgeHelper::sanitizeDomain(''));
check('spaces only', '', BadgeHelper::sanitizeDomain('   '));
check('garbage', '', BadgeHelper::sanitizeDomain('!!!'));
check('leading dot stripped', 'example.com', BadgeHelper::sanitizeDomain('.example.com.'));
check('xss attempt', '', BadgeHelper::sanitizeDomain('"><script>alert(1)</script>'));
check('quote injection', 'evil.com', BadgeHelper::sanitizeDomain('evil.com" onload="x'));

echo "\nresolveLanguage()\n";
check('explicit wins', 'ja', BadgeHelper::resolveLanguage('ja', 'uk-UA'));
check('explicit unknown falls through', 'uk', BadgeHelper::resolveLanguage('zz', 'uk-UA'));
check('auto full tag', 'uk', BadgeHelper::resolveLanguage('auto', 'uk-UA'));
check('auto pt-BR exact', 'pt-br', BadgeHelper::resolveLanguage('auto', 'pt-BR'));
check('auto pt-PT maps to pt-br', 'pt-br', BadgeHelper::resolveLanguage('auto', 'pt-PT'));
check('auto he maps to iw', 'iw', BadgeHelper::resolveLanguage('auto', 'he-IL'));
check('auto nb maps to no', 'no', BadgeHelper::resolveLanguage('auto', 'nb-NO'));
check('auto nn maps to no', 'no', BadgeHelper::resolveLanguage('auto', 'nn-NO'));
check('auto unknown falls back to en', 'en', BadgeHelper::resolveLanguage('auto', 'zh-CN'));
check('empty tag falls back to en', 'en', BadgeHelper::resolveLanguage('auto', ''));
check('empty setting behaves as auto', 'de', BadgeHelper::resolveLanguage('', 'de-DE'));

echo "\nresolveStyle()\n";
check('light', 'light', BadgeHelper::resolveStyle('light'));
check('dark', 'dark', BadgeHelper::resolveStyle('dark'));
check('auto', 'auto', BadgeHelper::resolveStyle('auto'));
check('unknown becomes auto', 'auto', BadgeHelper::resolveStyle('rainbow'));
check('empty becomes auto', 'auto', BadgeHelper::resolveStyle(''));

echo "\nclampWidth() / heightFor()\n";
check('default on zero', 240, BadgeHelper::clampWidth(0));
check('default on empty', 240, BadgeHelper::clampWidth(''));
check('below min', 80, BadgeHelper::clampWidth(10));
check('above max', 676, BadgeHelper::clampWidth(5000));
check('default on negative', 240, BadgeHelper::clampWidth(-40));
check('numeric string', 300, BadgeHelper::clampWidth('300'));
check('native ratio at 338', 106, BadgeHelper::heightFor(338));
check('ratio at 240', 75, BadgeHelper::heightFor(240));
check('ratio at 80', 25, BadgeHelper::heightFor(80));
check('en artwork is one pixel taller', 107, BadgeHelper::heightFor(338, 'en'));
check('en ratio at 240', 76, BadgeHelper::heightFor(240, 'en'));
check('unknown language uses the default', 106, BadgeHelper::heightFor(338, 'zz'));

echo "\nlink()\n";
check(
    'opt-in url',
    'https://google.com/preferences/source?q=example.com',
    BadgeHelper::link('example.com')
);

echo "\nbadgePath()\n";
check(
    'media alias path',
    '~/media/plg_system_preferredsources_yootheme/badges/uk',
    BadgeHelper::badgePath('uk')
);

echo "\nbuild()\n";
$badge = BadgeHelper::build([], 'uk-UA', 'test.nwet.online');
check('empty props use fallback host', 'test.nwet.online', $badge['domain']);
check('empty props auto language', 'uk', $badge['language']);
check('empty props auto style', 'auto', $badge['style']);
check('auto style renders light', 'light', $badge['variant']);
check('auto style swaps dark', true, $badge['darkSwap']);
check('default width', 240, $badge['width']);
check('default height', 75, $badge['height']);
check(
    'en badge height matches its artwork',
    76,
    BadgeHelper::build(['badge_language' => 'en'], 'uk-UA', 'test.nwet.online')['height']
);
check('new tab off by default', false, $badge['newTab']);

$badge = BadgeHelper::build(
    [
        'domain'         => 'https://news.example.com/section',
        'badge_language' => 'ja',
        'badge_style'    => 'dark',
        'badge_width'    => 400,
        'link_target'    => true,
    ],
    'uk-UA',
    'test.nwet.online'
);
check('explicit domain wins', 'news.example.com', $badge['domain']);
check('explicit language', 'ja', $badge['language']);
check('dark style', 'dark', $badge['variant']);
check('dark style has no swap', false, $badge['darkSwap']);
check('explicit width', 400, $badge['width']);
check('height follows width', 125, $badge['height']);
check('new tab on', true, $badge['newTab']);
check('link uses resolved domain', 'https://google.com/preferences/source?q=news.example.com', $badge['link']);

check(
    'unusable domain collapses',
    null,
    BadgeHelper::build(['domain' => '!!!'], 'en-GB', 'test.nwet.online')
);
check(
    'no domain and no host collapses',
    null,
    BadgeHelper::build([], 'en-GB', '')
);
check(
    'whitespace domain falls back to host',
    'test.nwet.online',
    BadgeHelper::build(['domain' => '   '], 'en-GB', 'test.nwet.online')['domain']
);

echo "\nmedia files\n";
$missing = [];

foreach (BadgeHelper::LANGUAGES as $language) {
    foreach (['badge_light.png', 'badge_light@2x.png', 'badge_dark.png', 'badge_dark@2x.png'] as $file) {
        $path = __DIR__ . "/../media/badges/{$language}/{$file}";

        if (!is_file($path)) {
            $missing[] = "{$language}/{$file}";
        }
    }
}

check('all 17 languages x 4 files present', [], $missing);
check('element icon present', true, is_file(__DIR__ . '/../media/icons/icon.svg'));
check('element small icon present', true, is_file(__DIR__ . '/../media/icons/iconSmall.svg'));

echo "\n" . ($failures === 0 ? "All {$total} checks passed.\n" : "{$failures} of {$total} checks FAILED.\n");

exit($failures === 0 ? 0 : 1);
