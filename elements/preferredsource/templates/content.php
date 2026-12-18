<?php

/**
 * Plain content template — used for search indexing and metadata extraction.
 *
 * @var array  $props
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

$src = Url::to(BadgeHelper::badgePath($badge['language'])) . "/badge_{$badge['variant']}.png";

$alt = (string) ($props['alt_text'] ?? '') !== ''
    ? (string) $props['alt_text']
    : \Joomla\CMS\Language\Text::sprintf(
        'PLG_SYSTEM_PREFERREDSOURCES_YOOTHEME_BADGE_ALT',
        $badge['domain']
    );

?>
<a href="<?= $this->e($badge['link']) ?>"><img src="<?= $this->e($src) ?>" alt="<?= $this->e($alt) ?>"></a>
