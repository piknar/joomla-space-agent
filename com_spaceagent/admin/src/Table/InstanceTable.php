<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

/**
 * Instance table class.
 */
class InstanceTable extends Table
{
    /**
     * Constructor
     *
     * @param   DatabaseDriver  $db  Database driver object.
     */
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__spaceagent_instances', 'id', $db);
    }

    /**
     * Method to store a row in the database from the Table instance properties.
     *
     * @param   boolean  $updateNulls  True to update fields even if they are null.
     *
     * @return  boolean  True on success.
     */
    public function store($updateNulls = false): bool
    {
        $date = Factory::getDate()->toSql();
        $user = Factory::getApplication()->getIdentity();

        if (!$this->id) {
            $this->created = $date;
        }

        $this->modified = $date;

        return parent::store($updateNulls);
    }

    /**
     * Method to perform sanity checks on the Table instance properties.
     *
     * @return  boolean  True if the instance is sane and able to be stored in the database.
     */
    public function check(): bool
    {
        try {
            parent::check();
        } catch (\Exception $e) {
            $this->setError($e->getMessage());
            return false;
        }

        if (trim($this->name) === '') {
            $this->setError('COM_SPACEAGENT_ERROR_NAME_REQUIRED');
            return false;
        }

        if ((int) $this->user_id <= 0) {
            $this->setError('COM_SPACEAGENT_ERROR_USER_ID_REQUIRED');
            return false;
        }

        return true;
    }
}
