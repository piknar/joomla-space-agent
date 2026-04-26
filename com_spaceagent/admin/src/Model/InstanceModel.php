<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;

/**
 * Instance model class.
 */
class InstanceModel extends AdminModel
{
    /**
     * The type alias for this content type.
     *
     * @var    string
     */
    public $typeAlias = 'com_spaceagent.instance';

    /**
     * Returns a reference to the a Table object.
     *
     * @param   string  $name    The name of the table.
     * @param   string  $prefix  The prefix for the table class name.
     * @param   array   $config  Configuration array for model. Optional.
     *
     * @return  \Joomla\CMS\Table\Table
     */
    public function getTable($name = 'Instance', $prefix = 'Administrator', $config = [])
    {
        return parent::getTable($name, $prefix, $config);
    }

    /**
     * Method to get the record form.
     *
     * @param   array    $data      Data for the form.
     * @param   boolean  $loadData  True if the form is to load its own data (default case), false if not.
     *
     * @return  \Joomla\CMS\Form\Form|bool  A Form object on success, false on failure
     */
    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm('com_spaceagent.instance', 'instance', ['control' => 'jform', 'load_data' => $loadData]);

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    /**
     * Method to get the data that should be injected in the form.
     *
     * @return  mixed  The data for the form.
     */
    protected function loadFormData()
    {
        $app  = \Joomla\CMS\Factory::getApplication();
        $data = $app->getUserState('com_spaceagent.edit.instance.data', []);

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }
}
