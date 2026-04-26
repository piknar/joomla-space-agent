<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Administrator\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseDriver;

/**
 * Space Agent admin helper class.
 */
abstract class SpaceagentHelper
{
    /**
     * Configure the Linkbar.
     *
     * @param   string  $vName  The name of the active view.
     *
     * @return  void
     */
    public static function addSubmenu(string $vName): void
    {
        HTMLHelper::_(
            'sidebar.addEntry',
            Text::_('COM_SPACEAGENT_DASHBOARD'),
            'index.php?option=com_spaceagent&view=dashboard',
            $vName === 'dashboard'
        );

        HTMLHelper::_(
            'sidebar.addEntry',
            Text::_('COM_SPACEAGENT_CONFIG'),
            'index.php?option=com_config&view=component&component=com_spaceagent',
            $vName === 'config'
        );
    }

    /**
     * Get the component parameters.
     *
     * @return  \Joomla\Registry\Registry
     */
    public static function getParams(): \Joomla\Registry\Registry
    {
        return ComponentHelper::getParams('com_spaceagent');
    }

    /**
     * Generate a signed token for a user to access their space-agent instance.
     *
     * @param   int     $userId     The user ID.
     * @param   string  $secret     Optional secret override.
     *
     * @return  string
     */
    public static function getUserToken(int $userId, string $secret = ''): string
    {
        if (empty($secret)) {
            $params = self::getParams();
            $secret = $params->get('api_key', '');
        }

        if (empty($secret)) {
            $secret = Factory::getApplication()->get('secret');
        }

        $timestamp = time();
        $payload   = json_encode([
            'uid' => $userId,
            'ts'  => $timestamp,
        ]);

        $signature = hash_hmac('sha256', $payload, $secret);

        return base64_encode($payload) . '.' . $signature;
    }

    /**
     * Verify a user token.
     *
     * @param   string  $token   The token string.
     * @param   string  $secret  Optional secret override.
     *
     * @return  int|null  User ID if valid, null otherwise.
     */
    public static function verifyToken(string $token, string $secret = ''): ?int
    {
        if (empty($secret)) {
            $params = self::getParams();
            $secret = $params->get('api_key', '');
        }

        if (empty($secret)) {
            $secret = Factory::getApplication()->get('secret');
        }

        $parts = explode('.', $token, 2);
        if (count($parts) !== 2) {
            return null;
        }

        [$payloadB64, $signature] = $parts;
        $payload = base64_decode($payloadB64);

        if (!$payload) {
            return null;
        }

        $expected = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $data = json_decode($payload, true);
        if (empty($data['uid']) || empty($data['ts'])) {
            return null;
        }

        // Token expires after 24 hours
        if ((time() - (int) $data['ts']) > 86400) {
            return null;
        }

        return (int) $data['uid'];
    }

    /**
     * Get or create a user's default instance.
     *
     * @param   int  $userId  The user ID.
     *
     * @return  object|null
     */
    public static function getUserInstance(int $userId): ?object
    {
        $db    = Factory::getContainer()->get(DatabaseDriver::class);
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__spaceagent_instances'))
            ->where($db->quoteName('user_id') . ' = ' . (int) $userId)
            ->where($db->quoteName('state') . ' = 1')
            ->order($db->quoteName('id') . ' ASC')
            ->setLimit(1);

        $db->setQuery($query);
        $result = $db->loadObject();

        return $result ?: null;
    }

    /**
     * Create a default instance for a user.
     *
     * @param   int     $userId     The user ID.
     * @param   string  $name       Instance name.
     * @param   array   $config     Optional configuration.
     *
     * @return  int|null  New instance ID or null on failure.
     */
    public static function createInstance(int $userId, string $name = 'default', array $config = []): ?int
    {
        $db    = Factory::getContainer()->get(DatabaseDriver::class);
        $params = self::getParams();

        $instance = new \stdClass();
        $instance->user_id   = $userId;
        $instance->name      = $name;
        $instance->space_path = '/spaces/' . $userId . '/' . $name;
        $instance->server_url = $params->get('server_url', 'https://space-agent.ai');
        $instance->config    = json_encode($config);
        $instance->state     = 1;

        $db->insertObject('#__spaceagent_instances', $instance);

        return $db->insertid() ?: null;
    }

    /**
     * Log an action.
     *
     * @param   int     $instanceId  The instance ID.
     * @param   int     $userId      The user ID.
     * @param   string  $action      The action name.
     * @param   array   $details     Optional details.
     *
     * @return  bool
     */
    public static function logAction(int $instanceId, int $userId, string $action, array $details = []): bool
    {
        $db = Factory::getContainer()->get(DatabaseDriver::class);

        $log = new \stdClass();
        $log->instance_id = $instanceId;
        $log->user_id     = $userId;
        $log->action      = $action;
        $log->details     = json_encode($details);

        return $db->insertObject('#__spaceagent_logs', $log);
    }
}
