<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

/**
 * Instance controller class.
 */
class InstanceController extends FormController
{
    /**
     * The prefix to use with controller messages.
     *
     * @var    string
     */
    protected $text_prefix = 'COM_SPACEAGENT';

    /**
     * The URL view item variable.
     *
     * @var    string
     */
    protected $view_item = 'instance';

    /**
     * The URL view list variable (redirects back to dashboard after save).
     *
     * @var    string
     */
    protected $view_list = 'dashboard';
}
