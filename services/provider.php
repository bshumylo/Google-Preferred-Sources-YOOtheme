<?php

/**
 * @package     PreferredSourcesYootheme
 * @subpackage  plg_system_preferredsources_yootheme
 *
 * @copyright   (C) 2026 Bohdan Shumylo. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Bshumylo\Plugin\System\PreferredsourcesYootheme\Extension\PreferredsourcesYootheme;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new PreferredsourcesYootheme(
                    (array) PluginHelper::getPlugin('system', 'preferredsources_yootheme')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
