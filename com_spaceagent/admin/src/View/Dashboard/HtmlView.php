<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
/**
 * Dashboard HTML view class.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * An array of instances
     *
     * @var    array
     */
    protected array $items = [];

    /**
     * The pagination object
     *
     * @var    \Joomla\CMS\Pagination\Pagination
     */
    protected $pagination;

    /**
     * The model state
     *
     * @var    \Joomla\CMS\Object\Object
     */
    protected $state;

    /**
     * The component params
     *
     * @var    \Joomla\Registry\Registry
     */
    protected $params;

    /**
     * Execute and display a template script.
     *
     * @param   string  $tpl  The name of the template file to parse.
     *
     * @return  void
     */
    public function display($tpl = null): void
    {
        $this->items      = $this->get('Items') ?? [];
        $this->pagination = $this->get('Pagination');
        $this->state      = $this->get('State') ?? new \Joomla\CMS\Object\CMSObject();
        $this->params     = ComponentHelper::getParams('com_spaceagent');

        $errors = $this->get('Errors');
        if (!empty($errors)) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return  void
     */
    protected function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_SPACEAGENT_DASHBOARD'), 'comments');

        $canDo = ContentHelper::getActions('com_spaceagent');

        if ($canDo->get('core.create')) {
            $toolbar = Toolbar::getInstance();
            $toolbar->linkButton('new', 'COM_SPACEAGENT_ADD_INSTANCE')
                ->url(Route::_('index.php?option=com_spaceagent&view=instance&task=instance.add'))
                ->icon('icon-new');
        }

        if ($canDo->get('core.admin') || $canDo->get('core.options')) {
            ToolbarHelper::preferences('com_spaceagent');
        }

        ToolbarHelper::help('JHELP_COMPONENTS_SPACEAGENT_DASHBOARD');
    }
}
