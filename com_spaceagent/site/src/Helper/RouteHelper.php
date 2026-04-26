<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Router\Route;

/**
 * Space Agent route helper.
 */
abstract class RouteHelper
{
    /**
     * Get the route to the space view.
     *
     * @param   int     $instanceId  The instance ID.
     * @param   string  $language    The language code.
     *
     * @return  string
     */
    public static function getSpaceRoute(int $instanceId = 0, string $language = ''): string
    {
        $link = 'index.php?option=com_spaceagent&view=space';

        if ($instanceId > 0) {
            $link .= '&id=' . $instanceId;
        }

        if ($language && Multilanguage::isEnabled()) {
            $link .= '&lang=' . $language;
        }

        return Route::_($link);
    }

    /**
     * Get the route to the embed view.
     *
     * @param   int     $instanceId  The instance ID.
     * @param   string  $language    The language code.
     *
     * @return  string
     */
    public static function getEmbedRoute(int $instanceId = 0, string $language = ''): string
    {
        $link = 'index.php?option=com_spaceagent&view=space&layout=embed&tmpl=component';

        if ($instanceId > 0) {
            $link .= '&id=' . $instanceId;
        }

        if ($language && Multilanguage::isEnabled()) {
            $link .= '&lang=' . $language;
        }

        return Route::_($link);
    }
}
