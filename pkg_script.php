<?php
/**
 * @package     Joomla.Package
 * @subpackage  pkg_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;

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
     * @var string The package name
     */
    protected string $package = 'pkg_spaceagent';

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
        $typeText = match ($type) {
            'install'   => Text::_('PKG_SPACEAGENT_INSTALLING'),
            'update'    => Text::_('PKG_SPACEAGENT_UPDATING'),
            'uninstall' => Text::_('PKG_SPACEAGENT_UNINSTALLING'),
            default     => $type,
        };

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
        if ($type === 'install' || $type === 'update') {
            echo '<div class="alert alert-success">';
            echo '<h4>' . Text::_('PKG_SPACEAGENT_SUCCESS_TITLE') . '</h4>';
            echo '<p>' . Text::_('PKG_SPACEAGENT_SUCCESS_DESC') . '</p>';
            echo '<ul>';
            echo '<li>' . Text::_('PKG_SPACEAGENT_SUCCESS_COMPONENT') . '</li>';
            echo '<li>' . Text::_('PKG_SPACEAGENT_SUCCESS_MODULE') . '</li>';
            echo '<li>' . Text::_('PKG_SPACEAGENT_SUCCESS_PLUGIN') . '</li>';
            echo '</ul>';
            echo '<p><a href="index.php?option=com_spaceagent" class="btn btn-primary">' . Text::_('PKG_SPACEAGENT_OPEN_DASHBOARD') . '</a></p>';
            echo '</div>';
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
};
