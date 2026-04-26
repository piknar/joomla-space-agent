<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$width   = $params->get('width', '100%');
$height  = $params->get('height', '400px');
$moduleId = $module->id;
?>

<div class="mod-spaceagent mod-spaceagent-default <?php echo $params->get('moduleclass_sfx', ''); ?>">
    <?php if (!$instance) : ?>
        <div class="alert alert-info">
            <?php echo Text::_('MOD_SPACEAGENT_NO_INSTANCE'); ?>
        </div>
    <?php else : ?>
        <div class="spaceagent-embed" style="width:<?php echo $width; ?>; height:<?php echo $height; ?>;">
            <iframe
                id="spaceagent-frame-<?php echo $moduleId; ?>"
                src="<?php echo $this->escape($embedUrl); ?>"
                style="width:100%; height:100%; border:none;"
                allow="fullscreen; microphone; camera; clipboard-write"
                loading="lazy"
                title="<?php echo Text::_('MOD_SPACEAGENT_IFRAME_TITLE'); ?>">
            </iframe>
        </div>
    <?php endif; ?>
</div>
