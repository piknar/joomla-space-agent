<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseDriver;

return new class () implements InstallerScriptInterface
{
    /**
     * @var string Minimum Joomla version required
     */
    protected string $minimumJoomla = '5.0';

    /**
     * @var string Minimum PHP version required
     */
    protected string $minimumPhp = '8.1';

    /**
     * @var string The extension name
     */
    protected string $extension = 'com_spaceagent';

    /**
     * @var DatabaseDriver
     */
    protected DatabaseDriver $db;

    /**
     * @var AdministratorApplication
     */
    protected AdministratorApplication $app;

    /**
     * Runs right before any installation action.
     *
     * @param   string            $type    Type of PreFlight action
     * @param   InstallerAdapter  $parent  Parent object calling object
     *
     * @return  bool  True on success
     */
    public function preflight(string $type, InstallerAdapter $parent): bool
    {
        return true;
    }

    /**
     * Runs right after any installation action.
     *
     * @param   string            $type    Type of PostFlight action
     * @param   InstallerAdapter  $parent  Parent object calling object
     *
     * @return  bool  True on success
     */
    public function postflight(string $type, InstallerAdapter $parent): bool
    {
        if ($type === 'install') {
            $this->app = $parent->getApplication();
            $this->db  = $parent->getDatabase();

            // Set default component params
            $this->setDefaultParams();
        }

        return true;
    }

    /**
     * Runs on installation.
     *
     * @param   InstallerAdapter  $parent  Parent object calling object
     *
     * @return  bool  True on success
     */
    public function install(InstallerAdapter $parent): bool
    {
        return true;
    }

    /**
     * Runs on update.
     *
     * @param   InstallerAdapter  $parent  Parent object calling object
     *
     * @return  bool  True on success
     */
    public function update(InstallerAdapter $parent): bool
    {
        return true;
    }

    /**
     * Runs on uninstallation.
     *
     * @param   InstallerAdapter  $parent  Parent object calling object
     *
     * @return  bool  True on success
     */
    public function uninstall(InstallerAdapter $parent): bool
    {
        return true;
    }

    /**
     * Set default component parameters on install.
     *
     * @return  void
     */
    protected function setDefaultParams(): void
    {
        $params = [
            'server_url'  => 'https://space-agent.ai',
            'default_theme' => 'dark',
            'api_key'     => '',
            'auto_create' => '1',
        ];

        $query = $this->db->getQuery(true)
            ->update($this->db->quoteName('#__extensions'))
            ->set($this->db->quoteName('params') . ' = ' . $this->db->quote(json_encode($params)))
            ->where($this->db->quoteName('element') . ' = ' . $this->db->quote('com_spaceagent'))
            ->where($this->db->quoteName('type') . ' = ' . $this->db->quote('component'));

        $this->db->setQuery($query)->execute();
    }
};
