<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Site\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

/**
 * Space Agent site display controller.
 */
class DisplayController extends BaseController
{
    /**
     * The default view.
     *
     * @var    string
     */
    protected $default_view = 'space';

    /**
     * Method to display a view.
     *
     * @param   boolean  $cachable   If true, the view output will be cached
     * @param   array    $urlparams  An array of safe URL parameters
     *
     * @return  static   This object to support chaining.
     */
    public function display($cachable = false, $urlparams = [])
    {
        $cachable = true;
        $user     = $this->app->getIdentity();

        if ($user->get('id')) {
            $cachable = false;
        }

        return parent::display($cachable, $urlparams);
    }
}
