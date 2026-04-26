<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\Component\Spaceagent\Administrator\Helper\SpaceagentHelper;

HTMLHelper::_('behavior.multiselect');
HTMLHelper::_('bootstrap.tooltip');

$params = SpaceagentHelper::getParams();
$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
?>

<form action="<?php echo Route::_('index.php?option=com_spaceagent&view=dashboard'); ?>" method="post" name="adminForm" id="adminForm">
    <div class="row">
        <div class="col-md-12">
            <div id="j-main-container" class="j-main-container">
                <?php if (empty($this->items)) : ?>
                    <div class="alert alert-info">
                        <span class="icon-info-circle" aria-hidden="true"></span>
                        <?php echo Text::_('COM_SPACEAGENT_NO_INSTANCES'); ?>
                    </div>
                <?php else : ?>
                    <table class="table" id="instanceList">
                        <caption class="visually-hidden">
                            <?php echo Text::_('COM_SPACEAGENT_INSTANCES_TABLE_CAPTION'); ?>
                        </caption>
                        <thead>
                            <tr>
                                <th scope="col" style="width:1%" class="text-center">
                                    <?php echo HTMLHelper::_('grid.checkall'); ?>
                                </th>
                                <th scope="col" style="width:1%" class="text-center">
                                    <?php echo Text::_('JSTATUS'); ?>
                                </th>
                                <th scope="col">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'a.name', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" style="width:10%">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'COM_SPACEAGENT_HEADING_USER', 'u.name', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" style="width:15%">
                                    <?php echo Text::_('COM_SPACEAGENT_HEADING_SERVER_URL'); ?>
                                </th>
                                <th scope="col" style="width:10%">
                                    <?php echo Text::_('COM_SPACEAGENT_HEADING_SPACE_PATH'); ?>
                                </th>
                                <th scope="col" style="width:10%" class="d-none d-md-table-cell">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_CREATED_DATE', 'a.created', $listDirn, $listOrder); ?>
                                </th>
                                <th scope="col" style="width:1%" class="d-none d-md-table-cell">
                                    <?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->items as $i => $item) : ?>
                                <tr class="row<?php echo $i % 2; ?>">
                                    <td class="text-center">
                                        <?php echo HTMLHelper::_('grid.id', $i, $item->id); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'instances.', true, 'cb'); ?>
                                    </td>
                                    <th scope="row">
                                        <?php echo $this->escape($item->name); ?>
                                    </th>
                                    <td>
                                        <?php echo $this->escape($item->user_name ?: $item->username); ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo $this->escape($item->server_url ?: $params->get('server_url')); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo $this->escape($item->server_url ?: $params->get('server_url')); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php echo $this->escape($item->space_path ?: '-'); ?>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC4')); ?>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <?php echo (int) $item->id; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php echo $this->pagination->getListFooter(); ?>
                <?php endif; ?>

                <input type="hidden" name="task" value="">
                <input type="hidden" name="boxchecked" value="0">
                <?php echo HTMLHelper::_('form.token'); ?>
            </div>
        </div>
    </div>
</form>

<div class="mt-4 card">
    <div class="card-body">
        <h5 class="card-title"><?php echo Text::_('COM_SPACEAGENT_SERVER_STATUS'); ?></h5>
        <p class="card-text">
            <strong><?php echo Text::_('COM_SPACEAGENT_CONFIG_SERVER_URL_LABEL'); ?>:</strong>
            <a href="<?php echo $this->escape($params->get('server_url')); ?>" target="_blank" rel="noopener noreferrer">
                <?php echo $this->escape($params->get('server_url')); ?>
            </a>
        </p>
        <p class="card-text">
            <strong><?php echo Text::_('COM_SPACEAGENT_CONFIG_DEFAULT_THEME_LABEL'); ?>:</strong>
            <?php echo $this->escape($params->get('default_theme', 'dark')); ?>
        </p>
        <p class="card-text">
            <strong><?php echo Text::_('COM_SPACEAGENT_CONFIG_AUTO_CREATE_LABEL'); ?>:</strong>
            <?php echo $params->get('auto_create') ? Text::_('JYES') : Text::_('JNO'); ?>
        </p>
    </div>
</div>
