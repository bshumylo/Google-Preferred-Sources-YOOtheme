<?php

/**
 * YOOtheme Pro builder element: Google Preferred Sources badge.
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

return [
    'name' => 'preferredsource',
    'title' => 'Google Preferred Sources',
    'group' => 'Bshumylo Extensions',
    'icon' => '${url:' . BadgeHelper::MEDIA_PATH . '/icons/icon.svg}',
    'iconSmall' => '${url:' . BadgeHelper::MEDIA_PATH . '/icons/iconSmall.svg}',
    'element' => true,
    'width' => 500,

    'defaults' => [
        'badge_language' => 'auto',
        'badge_style' => 'auto',
        'badge_width' => BadgeHelper::DEFAULT_WIDTH,
        'link_target' => true,
        'margin_top' => 'default',
        'margin_bottom' => 'default',
    ],

    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],

    'transforms' => [
        // Collapse the element when a domain was entered but is unusable.
        'render' => function ($node) {
            $domain = (string) ($node->props['domain'] ?? '');

            return trim($domain) === '' || BadgeHelper::sanitizeDomain($domain) !== '';
        },
    ],

    'fields' => [
        'domain' => [
            'label' => 'Domain',
            'description' =>
                'The domain visitors will be able to add as a preferred source. Leave empty to use the current site domain.',
            'attrs' => [
                'placeholder' => 'Current site domain',
            ],
            'source' => true,
        ],
        'badge_language' => [
            'label' => 'Badge Language',
            'description' =>
                'Google ships the badge in 17 languages. <em>Automatic</em> follows the language of the page.',
            'type' => 'select',
            'options' => [
                'Automatic' => 'auto',
                'Dansk (da)' => 'da',
                'Deutsch (de)' => 'de',
                'English (en)' => 'en',
                'Español (es)' => 'es',
                'Eesti (et)' => 'et',
                'Suomi (fi)' => 'fi',
                'Français (fr)' => 'fr',
                'हिन्दी (hi)' => 'hi',
                'עברית (iw)' => 'iw',
                '日本語 (ja)' => 'ja',
                '한국어 (ko)' => 'ko',
                'Norsk (no)' => 'no',
                'Português — Brasil (pt-br)' => 'pt-br',
                'Русский (ru)' => 'ru',
                'Svenska (sv)' => 'sv',
                'Türkçe (tr)' => 'tr',
                'Українська (uk)' => 'uk',
            ],
        ],
        'badge_style' => [
            'label' => 'Badge Style',
            'description' =>
                '<em>Automatic</em> switches between the light and dark badge via the <code>prefers-color-scheme</code> media query.',
            'type' => 'select',
            'options' => [
                'Automatic' => 'auto',
                'Light' => 'light',
                'Dark' => 'dark',
            ],
        ],
        'badge_width' => [
            'label' => 'Badge Width',
            'description' => 'Set the rendered badge width in pixels. The height follows the 338×106 aspect ratio.',
            'type' => 'range',
            'attrs' => [
                'min' => BadgeHelper::MIN_WIDTH,
                'max' => BadgeHelper::MAX_WIDTH,
                'step' => 10,
            ],
        ],
        'link_target' => [
            'label' => 'Link Target',
            'type' => 'checkbox',
            'text' => 'Open in a new window',
        ],
        'alt_text' => [
            'label' => 'Image Alt',
            'description' => 'Override the badge alt attribute. Leave empty for the default text.',
            'source' => true,
        ],

        'text_align' => '${builder.text_align}',
        'text_align_breakpoint' => '${builder.text_align_breakpoint}',
        'text_align_fallback' => '${builder.text_align_fallback}',

        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
        'maxwidth' => '${builder.maxwidth}',
        'maxwidth_breakpoint' => '${builder.maxwidth_breakpoint}',
        'block_align' => '${builder.block_align}',
        'block_align_breakpoint' => '${builder.block_align_breakpoint}',
        'block_align_fallback' => '${builder.block_align_fallback}',
        'animation' => '${builder.animation}',
        'visibility' => '${builder.visibility}',

        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'css' => [
            'label' => 'CSS',
            'description' =>
                'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-link</code>, <code>.el-image</code>',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element', '.el-link', '.el-image'],
            ],
            'source' => true,
        ],
        'transform' => '${builder.transform}',
    ],

    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'Badge',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'domain',
                                'badge_language',
                                'badge_style',
                                'badge_width',
                                'link_target',
                                'alt_text',
                            ],
                        ],
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
                                'text_align',
                                'text_align_breakpoint',
                                'text_align_fallback',
                                'margin_top',
                                'margin_bottom',
                                'maxwidth',
                                'maxwidth_breakpoint',
                                'block_align',
                                'block_align_breakpoint',
                                'block_align_fallback',
                                'animation',
                                'visibility',
                            ],
                        ],
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
];
