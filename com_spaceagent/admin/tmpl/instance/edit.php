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

HTMLHelper::_('behavior.formvalidator');
?>
<form action="<?php echo Route::_('index.php?option=com_spaceagent&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="instance-form" class="form-validate">
    <div class="row">
        <div class="col-md-9">
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title"><?php echo Text::_('COM_SPACEAGENT_INSTANCE_DETAILS'); ?></h4>
                    <div class="row">
                        <div class="col-12">
                            <?php echo $this->form->renderField('name'); ?>
                        </div>
                        <div class="col-12">
                            <?php echo $this->form->renderField('user_id'); ?>
                        </div>
                        <div class="col-12">
                            <?php echo $this->form->renderField('state'); ?>
                        </div>
                        <div class="col-12">
                            <?php echo $this->form->renderField('server_url'); ?>
                        </div>
                        <div class="col-12">
                            <?php echo $this->form->renderField('space_path'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="">
    <?php echo $this->form->renderField('id'); ?>
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
