<?php

/**
 * @package     PreferredSourcesYootheme
 * @subpackage  plg_system_preferredsources_yootheme
 *
 * @copyright   (C) 2026 Bohdan Shumylo. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

namespace Bshumylo\Plugin\System\PreferredsourcesYootheme\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Priority;
use Joomla\Event\SubscriberInterface;

/**
 * Registers the "Google Preferred Sources" element with the YOOtheme Pro
 * page builder. The plugin stays completely silent when YOOtheme Pro is not
 * installed, not enabled, or not bootstrapped for the current request.
 *
 * @see https://developers.google.com/search/docs/appearance/preferred-sources
 *
 * @since 1.0.0
 */
final class PreferredsourcesYootheme extends CMSPlugin implements SubscriberInterface
{
    /**
     * Autoload the plugin language files.
     *
     * @var    boolean
     * @since  1.0.0
     */
    protected $autoloadLanguage = true;

    /**
     * Returns the events this plugin subscribes to.
     *
     * plg_system_yootheme bootstraps the theme on onAfterInitialise with
     * Priority::HIGH, so NORMAL guarantees we run after the container exists.
     *
     * @return  array<string, array{string, int}>
     *
     * @since   1.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterInitialise' => ['registerBuilderElements', Priority::NORMAL],
        ];
    }

    /**
     * Adds the plugin's builder elements to the YOOtheme Pro builder.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function registerBuilderElements(): void
    {
        // No autoload: the class is only present once the theme bootstrap ran.
        if (!class_exists(\YOOtheme\Application::class, false)) {
            return;
        }

        $path = \dirname(__DIR__, 2) . '/elements/*/element.php';

        \YOOtheme\Application::getInstance()->extend(
            \YOOtheme\Builder::class,
            static function ($builder) use ($path): void {
                // Container::extend() runs this immediately when the Builder is
                // already resolved, so returning nothing keeps the instance intact.
                $builder->addTypePath($path);
            }
        );
    }
}
