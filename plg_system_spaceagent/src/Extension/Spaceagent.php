<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  System.spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Plugin\System\Spaceagent\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Plugin\CMSPlugin;

/**
 * System plugin for Space Agent integration.
 * Uses CMSPlugin's built-in event auto-registration (no SubscriberInterface needed).
 */
class Spaceagent extends CMSPlugin
{
    /**
     * Auto-load language files.
     * @var boolean
     */
    protected $autoloadLanguage = true;

    /**
     * Handle after route event - inject assets on space-agent pages.
     *
     * @return void
     */
    public function onAfterRoute(): void
    {
        try {
            $app = Factory::getApplication();

            if (!$app->isClient('site')) {
                return;
            }

            if ($app->getInput()->getCmd('option') !== 'com_spaceagent') {
                return;
            }

            $document = $app->getDocument();

            if (!($document instanceof \Joomla\CMS\Document\HtmlDocument)) {
                return;
            }

            $document->addScriptDeclaration(
                "window.addEventListener('message',function(e){" .
                "if(e.data&&e.data.type==='spaceagent:resize'){" .
                "var f=document.getElementById('spaceagent-frame');" .
                "if(f&&e.data.height)f.style.height=e.data.height+'px';}});"
            );
        } catch (\Throwable $e) {
            // Fail silently
        }
    }

    /**
     * Auto-create instance for new users.
     *
     * @param   array    $user     The user data.
     * @param   boolean  $isNew    Is this a new user?
     * @param   boolean  $success  Was the save successful?
     * @param   string   $msg      Error message if any.
     *
     * @return void
     */
    public function onUserAfterSave(array $user, bool $isNew, bool $success, string $msg = ''): void
    {
        try {
            if (!$isNew || !$success) {
                return;
            }

            if ((int) $this->params->get('auto_create', 1) !== 1) {
                return;
            }

            $userId = (int) ($user['id'] ?? 0);

            if (!$userId) {
                return;
            }

            $this->createUserInstance($userId);
        } catch (\Throwable $e) {
            // Fail silently
        }
    }

    /**
     * Cleanup instances on user delete.
     *
     * @param   array    $user     The user data.
     * @param   boolean  $success  Was the delete successful?
     *
     * @return void
     */
    public function onUserAfterDelete(array $user, bool $success): void
    {
        try {
            if (!$success) {
                return;
            }

            $userId = (int) ($user['id'] ?? 0);

            if (!$userId) {
                return;
            }

            $db    = Factory::getDbo();
            $query = $db->getQuery(true)
                ->delete($db->quoteName('#__spaceagent_instances'))
                ->where($db->quoteName('user_id') . ' = ' . $userId);
            $db->setQuery($query)->execute();
        } catch (\Throwable $e) {
            // Fail silently
        }
    }

    /**
     * Add space-agent tab to user profile form.
     *
     * @param   Form    $form  The form object.
     * @param   mixed   $data  The data being loaded.
     *
     * @return void
     */
    public function onContentPrepareForm(Form $form, $data): void
    {
        try {
            $name = $form->getName();

            if ($name !== 'com_users.user' && $name !== 'com_users.profile') {
                return;
            }

            Form::addFormPath(JPATH_PLUGINS . '/system/spaceagent/forms');
            $form->loadFile('spaceagent', false);
        } catch (\Throwable $e) {
            // Fail silently
        }
    }

    /**
     * Create a default instance for a user.
     *
     * @param   int  $userId  The user ID.
     *
     * @return void
     */
    protected function createUserInstance(int $userId): void
    {
        $params = ComponentHelper::getParams('com_spaceagent');
        $db     = Factory::getDbo();

        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__spaceagent_instances'))
            ->where($db->quoteName('user_id') . ' = ' . $userId);
        $db->setQuery($query);

        if ((int) $db->loadResult() > 0) {
            return;
        }

        $row             = new \stdClass();
        $row->user_id    = $userId;
        $row->name       = 'default';
        $row->space_path = '/spaces/' . $userId . '/default';
        $row->server_url = $params->get('server_url', '');
        $row->config     = json_encode(['theme' => $params->get('default_theme', 'dark')]);
        $row->state      = 1;

        $db->insertObject('#__spaceagent_instances', $row);
    }
}
