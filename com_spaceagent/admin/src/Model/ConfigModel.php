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

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\FormModel;
use Joomla\Registry\Registry;

/**
 * Config model for component parameters.
 */
class ConfigModel extends FormModel
{
    /**
     * Method to get a form object.
     *
     * @param   array    $data      Data for the form.
     * @param   boolean  $loadData  True if the form is to load its own data (default case), false if not.
     *
     * @return  Form|null
     */
    public function getForm($data = [], $loadData = true): ?Form
    {
        $form = $this->loadForm('com_spaceagent.config', 'config', ['control' => 'jform', 'load_data' => $loadData]);

        if (empty($form)) {
            return null;
        }

        return $form;
    }

    /**
     * Method to get the data that should be injected in the form.
     *
     * @return  mixed  The data for the form.
     */
    protected function loadFormData(): mixed
    {
        return ComponentHelper::getParams('com_spaceagent');
    }

    /**
     * Get component parameters as a Registry object.
     *
     * @return  Registry
     */
    public function getParams(): Registry
    {
        return ComponentHelper::getParams('com_spaceagent');
    }

    /**
     * Save component parameters.
     *
     * @param   array  $data  The form data.
     *
     * @return  bool
     */
    public function save(array $data = []): bool
    {
        $params = new Registry($data);
        $db     = $this->getDatabase();
        $query  = $db->getQuery(true)
            ->update($db->quoteName('#__extensions'))
            ->set($db->quoteName('params') . ' = ' . $db->quote($params->toString()))
            ->where($db->quoteName('element') . ' = ' . $db->quote('com_spaceagent'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'));

        $db->setQuery($query);

        return $db->execute();
    }
}
