<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Plugin\System\Spaceagent\Extension\Spaceagent;

return new class () implements ServiceProviderInterface
{
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new Spaceagent(
                    (array) PluginHelper::getPlugin('system', 'spaceagent')
                );

                return $plugin;
            }
        );
    }
};
