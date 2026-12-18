<?php

/**
 * Builder render template for the "Google Preferred Sources" element.
 *
 * @var array  $props
 * @var array  $attrs
 *
 * @package     PreferredSourcesYootheme
 * @subpackage  plg_system_preferredsources_yootheme
 *
 * @copyright   (C) 2026 Bohdan Shumylo. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

namespace YOOtheme;

use Bshumylo\Plugin\System\PreferredsourcesYootheme\BadgeHelper;

\defined('_JEXEC') or die;

/** @var Config $config */
$config = app(Config::class);

$badge = BadgeHelper::build(
    $props,
    strtr((string) $config('locale.code'), '_', '-'),
    (string) parse_url((string) $config('req.siteUrl'), PHP_URL_HOST)
);

if ($badge === null) {
    return;
}

$base = Url::to(BadgeHelper::badgePath($badge['language']));
$src = "{$base}/badge_{$badge['variant']}.png";
$srcset = fn(string $file): string => $file . ' 1x, ' . str_replace('.png', '@2x.png', $file) . ' 2x';

$alt = (string) ($props['alt_text'] ?? '') !== ''
    ? (string) $props['alt_text']
    : \Joomla\CMS\Language\Text::sprintf(
        'PLG_SYSTEM_PREFERREDSOURCES_YOOTHEME_BADGE_ALT',
        $badge['domain']
    );

$el = $this->el('div', [
    'class' => ['uk-preferredsource'],
]);

$link = $this->el('a', [
    'class' => ['el-link'],
    'href' => $badge['link'],
    'target' => $badge['newTab'] ? '_blank' : false,
    'rel' => $badge['newTab'] ? 'noopener noreferrer' : false,
]);

?>
<?= $el($props, $attrs) ?>

    <?= $link($props) ?>
        <picture>
            <?php if ($badge['darkSwap']) : ?>
            <source srcset="<?= $this->e($srcset("{$base}/badge_dark.png")) ?>" media="(prefers-color-scheme: dark)">
            <?php endif ?>
            <img class="el-image"
                 src="<?= $this->e($src) ?>"
                 srcset="<?= $this->e($srcset($src)) ?>"
                 alt="<?= $this->e($alt) ?>"
                 width="<?= (int) $badge['width'] ?>"
                 height="<?= (int) $badge['height'] ?>"
                 loading="lazy"
                 decoding="async"
                 style="max-width: 100%; height: auto;">
        </picture>
    <?= $link->end() ?>

<?= $el->end() ?>
