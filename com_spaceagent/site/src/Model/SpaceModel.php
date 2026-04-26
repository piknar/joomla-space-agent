<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\DatabaseDriver;
use Joomla\Database\ParameterType;

/**
 * Space model for the site.
 */
class SpaceModel extends BaseDatabaseModel
{
    /**
     * Get the user's space instance.
     *
     * @param   int  $userId  The user ID.
     *
     * @return  object|null
     */
    public function getUserInstance(int $userId): ?object
    {
        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__spaceagent_instances'))
            ->where($db->quoteName('user_id') . ' = :userId')
            ->where($db->quoteName('state') . ' = 1')
            ->order($db->quoteName('id') . ' ASC')
            ->setLimit(1);

        $query->bind(':userId', $userId, ParameterType::INTEGER);
        $db->setQuery($query);

        $result = $db->loadObject();

        return $result ?: null;
    }

    /**
     * Get all instances for a user.
     *
     * @param   int  $userId  The user ID.
     *
     * @return  array
     */
    public function getUserInstances(int $userId): array
    {
        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__spaceagent_instances'))
            ->where($db->quoteName('user_id') . ' = :userId')
            ->where($db->quoteName('state') . ' = 1')
            ->order($db->quoteName('name') . ' ASC');

        $query->bind(':userId', $userId, ParameterType::INTEGER);
        $db->setQuery($query);

        return $db->loadObjectList() ?: [];
    }

    /**
     * Get component parameters.
     *
     * @return  \Joomla\Registry\Registry
     */
    public function getParams(): \Joomla\Registry\Registry
    {
        return ComponentHelper::getParams('com_spaceagent');
    }

    /**
     * Create a default instance for a user.
     *
     * @param   int     $userId  The user ID.
     * @param   string  $name    Instance name.
     *
     * @return  int|null
     */
    public function createInstance(int $userId, string $name = 'default'): ?int
    {
        $params = $this->getParams();
        $db     = $this->getDatabase();

        $instance = new \stdClass();
        $instance->user_id    = $userId;
        $instance->name       = $name;
        $instance->space_path = '/spaces/' . $userId . '/' . $name;
        $instance->server_url = $params->get('server_url', 'https://space-agent.ai');
        $instance->config     = json_encode([
            'theme' => $params->get('default_theme', 'dark'),
        ]);
        $instance->state      = 1;

        $db->insertObject('#__spaceagent_instances', $instance);

        return $db->insertid() ?: null;
    }
}
