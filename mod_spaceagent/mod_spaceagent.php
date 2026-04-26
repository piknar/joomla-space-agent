<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

require ModuleHelper::getLayoutPath('mod_spaceagent', $params->get('layout', 'default'));
