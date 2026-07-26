<?php

/**
 * @package     PreferredSourcesYootheme
 * @subpackage  plg_system_preferredsources_yootheme
 *
 * @copyright   (C) 2026 Bohdan Shumylo. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

namespace Bshumylo\Plugin\System\PreferredsourcesYootheme;

\defined('_JEXEC') or die;

/**
 * Pure badge logic — no Joomla and no YOOtheme dependencies, so it can be
 * unit tested standalone and reused from the builder element templates.
 *
 * @since 1.0.0
 */
abstract class BadgeHelper
{
    /**
     * Badge languages shipped by Google (folder names under media/badges).
     *
     * @var    string[]
     * @since  1.0.0
     */
    public const LANGUAGES = [
        'da', 'de', 'en', 'es', 'et', 'fi', 'fr', 'hi', 'iw', 'ja',
        'ko', 'no', 'pt-br', 'ru', 'sv', 'tr', 'uk',
    ];

    /**
     * Intrinsic size of the badge artwork, measured from the shipped PNGs.
     *
     * @since  1.0.0
     */
    public const NATIVE_WIDTH  = 338;
    public const NATIVE_HEIGHT = 106;

    /**
     * Languages whose artwork deviates from NATIVE_HEIGHT. Only used to keep
     * the reserved width/height ratio exact, so the badge causes no layout shift.
     *
     * @var    array<string, int>
     * @since  1.0.0
     */
    private const NATIVE_HEIGHTS = [
        'en' => 107,
    ];

    /**
     * Allowed rendered width, in CSS pixels.
     *
     * @since  1.0.0
     */
    public const MIN_WIDTH     = 80;
    public const MAX_WIDTH     = 676;
    public const DEFAULT_WIDTH = 240;

    /**
     * Media folder the badges are installed into.
     *
     * @var    string
     * @since  1.0.0
     */
    public const MEDIA_PATH = '~/media/plg_system_preferredsources_yootheme';

    /**
     * Language tags that have no badge of their own but map onto one.
     *
     * @var    array<string, string>
     * @since  1.0.0
     */
    private const LANGUAGE_MAP = [
        'he' => 'iw',
        'nb' => 'no',
        'nn' => 'no',
        'pt' => 'pt-br',
    ];

    /**
     * Reduces user input to a bare hostname. Accepts full URLs, hosts with a
     * path, or a plain domain; returns an empty string for anything unusable.
     *
     * @param   string  $domain  Raw domain or URL.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    public static function sanitizeDomain(string $domain): string
    {
        $domain = strtolower(trim($domain));

        // Drop a leading scheme ("https://") or scheme-relative prefix ("//").
        $domain = (string) preg_replace('~^(?:[a-z][a-z0-9+.-]*:)?//~', '', $domain);

        // Keep the leading hostname run only. Everything from the first character
        // that cannot appear in a host (/ : ? # " space …) onwards is dropped, so
        // injected markup is truncated instead of being squashed into a "domain".
        preg_match('/^[a-z0-9.-]*/', $domain, $matches);
        $domain = trim($matches[0], '.-');

        // Validate label boundaries; "localhost" stays valid for local testing.
        $label = '[a-z0-9](?:[a-z0-9-]*[a-z0-9])?';

        return preg_match("/^{$label}(?:\.{$label})*$/", $domain) ? $domain : '';
    }

    /**
     * Maps a document language tag onto an available badge language.
     *
     * @param   string  $requested  Element setting: "auto" or a badge language.
     * @param   string  $documentTag  Current document language, e.g. "uk-UA".
     *
     * @return  string
     *
     * @since   1.0.0
     */
    public static function resolveLanguage(string $requested, string $documentTag): string
    {
        $requested = strtolower(trim($requested));

        if ($requested !== '' && $requested !== 'auto' && \in_array($requested, self::LANGUAGES, true)) {
            return $requested;
        }

        $tag = strtolower(trim($documentTag));

        // Full-tag matches first (pt-br), then special cases, then the primary subtag.
        if (\in_array($tag, self::LANGUAGES, true)) {
            return $tag;
        }

        $primary = explode('-', $tag)[0];
        $primary = self::LANGUAGE_MAP[$primary] ?? $primary;

        return \in_array($primary, self::LANGUAGES, true) ? $primary : 'en';
    }

    /**
     * Normalises the style setting.
     *
     * @param   string  $style  Raw style setting.
     *
     * @return  string  One of auto, light, dark.
     *
     * @since   1.0.0
     */
    public static function resolveStyle(string $style): string
    {
        $style = strtolower(trim($style));

        return \in_array($style, ['auto', 'light', 'dark'], true) ? $style : 'auto';
    }

    /**
     * Clamps the rendered width into the supported range.
     *
     * @param   mixed  $width  Raw width setting.
     *
     * @return  integer
     *
     * @since   1.0.0
     */
    public static function clampWidth($width): int
    {
        $width = (int) $width;

        if ($width <= 0) {
            $width = self::DEFAULT_WIDTH;
        }

        return max(self::MIN_WIDTH, min(self::MAX_WIDTH, $width));
    }

    /**
     * Height that preserves the native badge aspect ratio.
     *
     * @param   integer  $width     Rendered width.
     * @param   string   $language  Badge language, whose artwork may differ by a pixel.
     *
     * @return  integer
     *
     * @since   1.0.0
     */
    public static function heightFor(int $width, string $language = ''): int
    {
        $native = self::NATIVE_HEIGHTS[$language] ?? self::NATIVE_HEIGHT;

        return (int) round($width * $native / self::NATIVE_WIDTH);
    }

    /**
     * Google's "preferred sources" opt-in URL for a domain.
     *
     * @param   string  $domain  Sanitised domain.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    public static function link(string $domain): string
    {
        return 'https://google.com/preferences/source?q=' . urlencode($domain);
    }

    /**
     * Turns raw element props into everything a template needs.
     *
     * @param   array<string, mixed>  $props        Builder element props.
     * @param   string                $documentTag  Current document language tag.
     * @param   string                $fallbackHost Host used when no domain is set.
     *
     * @return  array<string, mixed>|null  Null when no usable domain exists.
     *
     * @since   1.0.0
     */
    public static function build(array $props, string $documentTag, string $fallbackHost = ''): ?array
    {
        $raw    = (string) ($props['domain'] ?? '');
        $domain = self::sanitizeDomain($raw);

        // An explicitly configured but unusable domain must not silently fall back.
        if ($domain === '' && trim($raw) === '') {
            $domain = self::sanitizeDomain($fallbackHost);
        }

        if ($domain === '') {
            return null;
        }

        $language = self::resolveLanguage((string) ($props['badge_language'] ?? 'auto'), $documentTag);
        $style    = self::resolveStyle((string) ($props['badge_style'] ?? 'auto'));
        $width    = self::clampWidth($props['badge_width'] ?? self::DEFAULT_WIDTH);

        return [
            'domain'   => $domain,
            'link'     => self::link($domain),
            'language' => $language,
            'style'    => $style,
            // "auto" ships the light badge and swaps to dark via prefers-color-scheme.
            'variant'  => $style === 'dark' ? 'dark' : 'light',
            'darkSwap' => $style === 'auto',
            'width'    => $width,
            'height'   => self::heightFor($width, $language),
            'newTab'   => !empty($props['link_target']),
        ];
    }

    /**
     * Path alias of the badge folder for a language, resolvable by
     * YOOtheme\Url::to() and by Joomla via Uri::root(true).
     *
     * @param   string  $language  Badge language.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    public static function badgePath(string $language): string
    {
        return self::MEDIA_PATH . '/badges/' . $language;
    }
}
