<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Module\Spaceagent\Site\Dispatcher;

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Language\Text;
use Joomla\Module\Spaceagent\Site\Helper\SpaceagentHelper;

/**
 * Space Agent module dispatcher.
 */
class Dispatcher extends AbstractModuleDispatcher
{
    /**
     * Returns the layout data.
     *
     * @return  array
     */
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();

        $user     = $this->app->getIdentity();
        $userId   = (int) $user->get('id');

        if (!$userId) {
            $data['instance'] = null;
            $data['token']    = '';
            $data['embedUrl'] = '';
            return $data;
        }

        $data['instance'] = SpaceagentHelper::getInstance($data['params'], $user);
        $data['token']    = SpaceagentHelper::getUserToken($userId);

        if ($data['instance']) {
            $theme = $data['params']->get('theme', '');
            $data['embedUrl'] = SpaceagentHelper::getEmbedUrl($data['instance'], $userId, $theme);
        } else {
            $data['embedUrl'] = '';
        }

        return $data;
    }
}
