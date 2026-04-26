<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Module\Spaceagent\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\User\User;
use Joomla\Database\DatabaseDriver;
use Joomla\Database\ParameterType;

/**
 * Space Agent module helper.
 */
class SpaceagentHelper
{
    /**
     * Get a user's instance data.
     *
     * @param   \Joomla\Registry\Registry  $params  Module parameters.
     * @param   User|null                  $user    The user object.
     *
     * @return  object|null
     */
    public static function getInstance(\Joomla\Registry\Registry $params, ?User $user = null): ?object
    {
        if (!$user) {
            $user = Factory::getApplication()->getIdentity();
        }

        $userId = (int) $user->get('id');
        if (!$userId) {
            return null;
        }

        $db    = Factory::getContainer()->get(DatabaseDriver::class);
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__spaceagent_instances'))
            ->where($db->quoteName('user_id') . ' = :userId')
            ->where($db->quoteName('state') . ' = 1')
            ->order($db->quoteName('id') . ' ASC')
            ->setLimit(1);

        $query->bind(':userId', $userId, ParameterType::INTEGER);
        $db->setQuery($query);

        $instance = $db->loadObject();

        // Auto-create if enabled
        if (!$instance && $params->get('auto_create', 1)) {
            $instance = self::createInstance($userId, $params);
        }

        return $instance ?: null;
    }

    /**
     * Generate a signed token for iframe authentication.
     *
     * @param   int     $userId  The user ID.
     *
     * @return  string
     */
    public static function getUserToken(int $userId): string
    {
        if (class_exists('\\Joomla\\Component\\Spaceagent\\Administrator\\Helper\\SpaceagentHelper')) {
            return \Joomla\Component\Spaceagent\Administrator\Helper\SpaceagentHelper::getUserToken($userId);
        }

        // Fallback token generation
        $params = ComponentHelper::getParams('com_spaceagent');
        $secret = $params->get('api_key', '');
        if (empty($secret)) {
            $secret = Factory::getApplication()->get('secret');
        }

        $timestamp = time();
        $payload   = json_encode(['uid' => $userId, 'ts' => $timestamp]);
        $signature = hash_hmac('sha256', $payload, $secret);

        return base64_encode($payload) . '.' . $signature;
    }

    /**
     * Create a default instance for a user.
     *
     * @param   int                        $userId  The user ID.
     * @param   \Joomla\Registry\Registry  $params  Module/component parameters.
     *
     * @return  object|null
     */
    protected static function createInstance(int $userId, \Joomla\Registry\Registry $params): ?object
    {
        $db = Factory::getContainer()->get(DatabaseDriver::class);

        $instance = new \stdClass();
        $instance->user_id    = $userId;
        $instance->name       = 'default';
        $instance->space_path = '/spaces/' . $userId . '/default';
        $instance->server_url = $params->get('server_url', ComponentHelper::getParams('com_spaceagent')->get('server_url', 'https://space-agent.ai'));
        $instance->config     = json_encode([
            'theme' => $params->get('theme', ComponentHelper::getParams('com_spaceagent')->get('default_theme', 'dark')),
        ]);
        $instance->state      = 1;

        $db->insertObject('#__spaceagent_instances', $instance);

        if ($db->insertid()) {
            $instance->id = $db->insertid();
            return $instance;
        }

        return null;
    }

    /**
     * Build the embed URL for an instance.
     *
     * @param   object  $instance  The instance object.
     * @param   int     $userId    The user ID.
     * @param   string  $theme     Optional theme override.
     *
     * @return  string
     */
    public static function getEmbedUrl(object $instance, int $userId, string $theme = ''): string
    {
        $serverUrl = $instance->server_url ?: ComponentHelper::getParams('com_spaceagent')->get('server_url', 'https://space-agent.ai');
        $token     = self::getUserToken($userId);

        $url = $serverUrl . '/enter?token=' . urlencode($token) . '&uid=' . $userId;

        if ($theme) {
            $url .= '&theme=' . urlencode($theme);
        }

        return $url;
    }
}
