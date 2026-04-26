<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Administrator\View\Instance;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

/**
 * Instance Edit HTML View.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * The form object.
     *
     * @var \Joomla\CMS\Form\Form
     */
    protected $form;

    /**
     * The active item.
     *
     * @var object
     */
    protected $item;

    /**
     * The model state.
     *
     * @var object
     */
    protected $state;

    /**
     * Display the view.
     *
     * @param   string  $tpl  Template name.
     *
     * @return  void
     */
    public function display($tpl = null): void
    {
        $this->form  = $this->get('Form');
        $this->item  = $this->get('Item');
        $this->state = $this->get('State');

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
        Factory::getApplication()->input->set('hidemainmenu', true);

        $isNew = ($this->item->id == 0);
        ToolbarHelper::title(
            Text::_($isNew ? 'COM_SPACEAGENT_ADD_INSTANCE' : 'COM_SPACEAGENT_EDIT_INSTANCE'),
            'comments'
        );

        ToolbarHelper::apply('instance.apply');
        ToolbarHelper::save('instance.save');
        ToolbarHelper::cancel('instance.cancel', $isNew ? 'JCANCEL' : 'JTOOLBAR_CLOSE');
    }
}
