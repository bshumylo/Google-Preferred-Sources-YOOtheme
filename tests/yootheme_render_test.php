<?php

/**
 * Headless integration test against the real YOOtheme Pro code base.
 *
 *   php tests/yootheme_render_test.php /path/to/yootheme_j_5.x.x.zip
 *   php tests/yootheme_render_test.php /path/to/extracted/tpl_template
 *
 * Builds a throwaway site tree, boots the genuine YOOtheme container
 * (Application, Config, View, Builder), registers this plugin's elements the
 * same way the system plugin does, and renders a real builder layout.
 *
 * The Joomla platform package is deliberately not loaded — the two things it
 * provides (URL base and locale) are injected instead, which keeps the test
 * runnable without a Joomla installation.
 *
 * @copyright  (C) 2026 Bohdan Shumylo
 * @license    GPL-2.0-or-later
 */

// ------------------------------------------------------------------ stubs
namespace {
    \define('_JEXEC', 1);
}

namespace Joomla\CMS\Language {
    class Text
    {
        /**
         * @param  mixed  ...$args
         */
        public static function sprintf(string $key, ...$args): string
        {
            $strings = [
                'PLG_SYSTEM_PREFERREDSOURCES_YOOTHEME_BADGE_ALT'
                    => 'Add %s to your preferred sources on Google',
            ];

            return sprintf($strings[$key] ?? $key, ...$args);
        }

        public static function _(string $key): string
        {
            return $key;
        }
    }
}

namespace Joomla\CMS\Plugin {
    class CMSPlugin
    {
        protected $autoloadLanguage = false;
        protected $app;

        /**
         * @param  array<string, mixed>  $config
         */
        public function __construct(array $config = [])
        {
        }

        public function setApplication($app): void
        {
            $this->app = $app;
        }
    }
}

namespace Joomla\Event {
    interface SubscriberInterface
    {
        public static function getSubscribedEvents(): array;
    }

    final class Priority
    {
        public const MIN = -3;
        public const LOW = -2;
        public const BELOW_NORMAL = -1;
        public const NORMAL = 0;
        public const ABOVE_NORMAL = 1;
        public const HIGH = 2;
        public const MAX = 3;
    }
}

// ------------------------------------------------------------------ runner
namespace {
    use YOOtheme\Application;
    use YOOtheme\Builder;
    use YOOtheme\Config;
    use YOOtheme\Path;
    use YOOtheme\Url;

    $failures = 0;
    $total    = 0;

    function check(string $label, bool $condition, string $detail = ''): void
    {
        global $failures, $total;

        $total++;

        if ($condition) {
            echo "  ok   {$label}\n";

            return;
        }

        $failures++;
        echo "  FAIL {$label}\n";

        if ($detail !== '') {
            echo "       {$detail}\n";
        }
    }

    function contains(string $haystack, string $needle): bool
    {
        return strpos($haystack, $needle) !== false;
    }

    function rmtree(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        rmdir($dir);
    }

    function copytree(string $from, string $to): void
    {
        @mkdir($to, 0777, true);

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($items as $item) {
            $target = $to . '/' . $items->getSubPathName();

            $item->isDir() ? @mkdir($target, 0777, true) : copy($item->getPathname(), $target);
        }
    }

    // -------------------------------------------------------------- locate
    $pluginDir = \dirname(__DIR__);
    $source    = $argv[1] ?? getenv('YOOTHEME_PACKAGE') ?: '';

    if ($source === '') {
        fwrite(STDERR, "Usage: php tests/yootheme_render_test.php <yootheme_j_5.x.x.zip|tpl_template dir>\n");
        fwrite(STDERR, "       (or set YOOTHEME_PACKAGE)\n");
        exit(2);
    }

    $work = sys_get_temp_dir() . '/preferredsources-yootheme-test';
    rmtree($work);
    @mkdir($work . '/templates', 0777, true);

    if (is_dir($source)) {
        $themeSource = $source;
    } else {
        if (!is_file($source)) {
            fwrite(STDERR, "Not found: {$source}\n");
            exit(2);
        }

        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive();

            if ($zip->open($source) !== true) {
                fwrite(STDERR, "Cannot open zip: {$source}\n");
                exit(2);
            }

            $zip->extractTo($work . '/pkg');
            $zip->close();
        } else {
            // No ext-zip: fall back to the unzip binary.
            exec(sprintf('unzip -q %s -d %s', escapeshellarg($source), escapeshellarg($work . '/pkg')), $out, $code);

            if ($code !== 0) {
                fwrite(STDERR, "Neither ext-zip nor the unzip binary could extract {$source}\n");
                exit(2);
            }
        }

        $themeSource = $work . '/pkg/packages/tpl_template';
    }

    if (!is_file($themeSource . '/template_bootstrap.php')) {
        fwrite(STDERR, "tpl_template not found in {$themeSource}\n");
        exit(2);
    }

    // -------------------------------------------------------- fake site tree
    // Named $siteRoot on purpose: the theme bootstrap is require()d into this
    // scope below and assigns its own $root.
    $siteRoot = $work . '/site';
    @mkdir($siteRoot . '/templates', 0777, true);
    @mkdir($siteRoot . '/plugins/system', 0777, true);
    @mkdir($siteRoot . '/media', 0777, true);

    copytree($themeSource, $siteRoot . '/templates/yootheme');
    copytree($pluginDir, $siteRoot . '/plugins/system/preferredsources_yootheme');
    copytree($pluginDir . '/media', $siteRoot . '/media/plg_system_preferredsources_yootheme');

    $pluginRoot = $siteRoot . '/plugins/system/preferredsources_yootheme';

    spl_autoload_register(static function (string $class) use ($pluginRoot): void {
        $prefix = 'Bshumylo\\Plugin\\System\\PreferredsourcesYootheme\\';

        if (strpos($class, $prefix) !== 0) {
            return;
        }

        $file = $pluginRoot . '/src/' . strtr(substr($class, \strlen($prefix)), '\\', '/') . '.php';

        if (is_file($file)) {
            require $file;
        }
    });

    // ------------------------------------------------------------- bootstrap
    /** @var Application $app */
    $app = require $siteRoot . '/templates/yootheme/bootstrap.php';

    // Normally provided by packages/platform-joomla/bootstrap.php.
    Url::setBase('');
    Path::setAlias('~', $siteRoot);

    $app->load('~theme/packages/{builder,builder-source}/bootstrap.php');

    /** @var Config $config */
    $config = $app->get(Config::class);
    $config->add('app', ['rootDir' => $siteRoot, 'isCustomizer' => false]);
    $config->add('req', ['baseUrl' => '', 'rootUrl' => '', 'siteUrl' => 'https://test.nwet.online']);
    $config->add('locale', ['code' => 'uk_UA', 'rtl' => false]);

    echo "bootstrap\n";
    check('YOOtheme Application booted', $app instanceof Application);

    // ----------------------------------------- registration via the real plugin
    // Runs before the Builder is resolved, i.e. the deferred-extender branch of
    // Container::extend() — the same order as on a live site.
    $plugin = new \Bshumylo\Plugin\System\PreferredsourcesYootheme\Extension\PreferredsourcesYootheme([]);

    echo "\nplugin\n";
    $events = $plugin::getSubscribedEvents();
    check('subscribes to onAfterInitialise', isset($events['onAfterInitialise']));
    check(
        'runs after plg_system_yootheme (priority below HIGH)',
        ($events['onAfterInitialise'][1] ?? \Joomla\Event\Priority::MAX) < \Joomla\Event\Priority::HIGH,
        'priority: ' . var_export($events['onAfterInitialise'][1] ?? null, true)
    );

    $plugin->registerBuilderElements();

    /** @var Builder $builder */
    $builder = $app->get(Builder::class);

    // Second call with the Builder already resolved: Container::extend() now
    // runs the callback immediately and throws if it returns a new instance.
    $plugin->registerBuilderElements();

    $type = $builder->getType('preferredsource');

    echo "\nelement registration\n";
    check('element type registered', $type !== null);

    if ($type === null) {
        echo "\nAborting: element was not registered.\n";
        exit(1);
    }

    check('title', $type->title === 'Google Preferred Sources', "got: {$type->title}");
    check('group', $type->group === 'Bshumylo Extensions', "got: {$type->group}");
    check('is an element', $type->element === true);
    check('render template exists', is_file($type->templates['render'] ?? ''));
    check('content template exists', is_file($type->templates['content'] ?? ''));

    // ------------------------------------------------- customizer JSON payload
    $json = json_decode(json_encode($type), true);

    echo "\ncustomizer payload\n";
    check(
        'icon resolves to a site URL',
        ($json['icon'] ?? '') === '/media/plg_system_preferredsources_yootheme/icons/icon.svg',
        'got: ' . ($json['icon'] ?? '(none)')
    );
    check(
        'small icon resolves to a site URL',
        ($json['iconSmall'] ?? '') === '/media/plg_system_preferredsources_yootheme/icons/iconSmall.svg',
        'got: ' . ($json['iconSmall'] ?? '(none)')
    );
    check(
        'builder field references resolved',
        \is_array($json['fields']['margin_top'] ?? null)
            && ($json['fields']['margin_top']['label'] ?? '') === 'Margin Top',
        'margin_top: ' . var_export($json['fields']['margin_top'] ?? null, true)
    );
    check(
        'advanced tab resolved',
        ($json['fieldset']['default']['fields'][1]['title'] ?? '') === 'Advanced'
    );
    check('domain field is dynamic-content enabled', ($json['fields']['domain']['source'] ?? false) === true);

    // ------------------------------------------------------------- rendering
    // The element is nested in a real layout so the builder's own transforms
    // (defaults, normalize, margins, alignment, custom id/class, collapsing)
    // run exactly as they do on a live page. Only the element node itself is
    // then rendered, which keeps the theme's section/row/column templates —
    // and their platform dependencies — out of the test.
    $layout = static fn(array $props): string => json_encode([
        'type' => 'layout',
        'children' => [[
            'type' => 'section',
            'children' => [[
                'type' => 'row',
                'children' => [[
                    'type' => 'column',
                    // Siblings on both sides: the builder deliberately drops the
                    // top margin on the first child and the bottom margin on the
                    // last one, so a lone element could never show either.
                    'children' => [
                        ['type' => 'divider'],
                        ['type' => 'preferredsource', 'props' => $props],
                        ['type' => 'divider'],
                    ],
                ]],
            ]],
        ]],
    ]);

    $find = static function (?object $node) use (&$find): ?object {
        if ($node === null) {
            return null;
        }

        if (($node->type ?? '') === 'preferredsource') {
            return $node;
        }

        foreach ($node->children ?? [] as $child) {
            if ($found = $find($child)) {
                return $found;
            }
        }

        return null;
    };

    $render = static function (array $props, string $context = 'render') use ($builder, $layout, $find): string {
        $node = $find($builder->load($layout($props), ['context' => $context]));

        return $node === null ? '' : (string) $builder->render($node, ['context' => $context]);
    };

    echo "\nrender: defaults\n";
    $html = $render([]);

    check('badge markup present', contains($html, 'uk-preferredsource'), $html);
    check('default margin class from builder', contains($html, 'uk-margin'), $html);
    check(
        'falls back to the site host',
        contains($html, 'href="https://google.com/preferences/source?q=test.nwet.online"'),
        $html
    );
    check(
        'auto language follows locale uk_UA',
        contains($html, '/media/plg_system_preferredsources_yootheme/badges/uk/badge_light.png'),
        $html
    );
    check('dark variant offered via prefers-color-scheme', contains($html, 'media="(prefers-color-scheme: dark)"'), $html);
    check('srcset has 1x and 2x', contains($html, 'badge_light@2x.png 2x'), $html);
    check('default width', contains($html, 'width="240"'), $html);
    check('aspect ratio height', contains($html, 'height="75"'), $html);
    check('lazy loading', contains($html, 'loading="lazy"'), $html);
    check('alt text rendered', contains($html, 'alt="Add test.nwet.online to your preferred sources on Google"'), $html);
    check('new tab on by default', contains($html, 'target="_blank"'), $html);
    check(
        'referenced badge file exists on disk',
        is_file($siteRoot . '/media/plg_system_preferredsources_yootheme/badges/uk/badge_light.png')
    );

    echo "\nrender: explicit settings\n";
    $html = $render([
        'domain'         => 'https://news.example.com/section',
        'badge_language' => 'ja',
        'badge_style'    => 'dark',
        'badge_width'    => 400,
        'link_target'    => true,
        'text_align'     => 'center',
        'margin_top'     => 'large',
        'margin_bottom'  => 'small',
        'class'          => 'my-badge',
        'id'             => 'badge-1',
    ]);

    check('domain normalised from URL', contains($html, 'q=news.example.com'), $html);
    check('explicit language', contains($html, '/badges/ja/badge_dark.png'), $html);
    check('dark style has no prefers-color-scheme source', !contains($html, 'prefers-color-scheme'), $html);
    check('explicit width', contains($html, 'width="400"'), $html);
    check('height follows width', contains($html, 'height="125"'), $html);

    // The English artwork is 338x107 while every other language is 338x106.
    $htmlEn = $render(['badge_language' => 'en', 'badge_width' => 240]);
    check('en badge reserves its own height', contains($htmlEn, 'height="76"'), $htmlEn);
    check('new tab', contains($html, 'target="_blank"'), $html);
    check('rel noopener', contains($html, 'rel="noopener noreferrer"'), $html);
    check('text alignment class from builder', contains($html, 'uk-text-center'), $html);
    check('top margin class from builder', contains($html, 'uk-margin-large-top'), $html);
    check('bottom margin class from builder', contains($html, 'uk-margin-small-bottom'), $html);
    check('custom class applied', contains($html, 'my-badge'), $html);
    check('custom id applied', contains($html, 'id="badge-1"'), $html);

    echo "\nrender: collapsing\n";
    $html = $render(['domain' => '"><script>alert(1)</script>']);
    check('unusable domain collapses the element', !contains($html, 'uk-preferredsource'), $html);
    check('no script leaked into output', !contains($html, '<script'), $html);

    $html = $render(['domain' => 'evil.com" onload="x']);
    check('attribute injection truncated to the host', contains($html, 'q=evil.com"'), $html);
    check('no onload attribute injected', !contains($html, 'onload'), $html);

    echo "\nrender: content context\n";
    $html = $render(['domain' => 'example.com'], 'content');
    check('content template renders a plain link', contains($html, '<a href="https://google.com/preferences/source?q=example.com">'), $html);
    check('content template renders an image', contains($html, '<img src="/media/plg_system_preferredsources_yootheme/badges/'), $html);

    // ----------------------------------------------------------------- done
    rmtree($work);

    echo "\n" . ($failures === 0 ? "All {$total} checks passed.\n" : "{$failures} of {$total} checks FAILED.\n");

    exit($failures === 0 ? 0 : 1);
}
