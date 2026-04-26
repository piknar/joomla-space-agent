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

$moduleId = $module->id;
$width    = $params->get('width', '320px');
$height   = $params->get('height', '480px');
?>

<div class="mod-spaceagent mod-spaceagent-widget <?php echo $params->get('moduleclass_sfx', ''); ?>">
    <?php if (!$instance) : ?>
        <button class="btn btn-primary spaceagent-widget-toggle" type="button"
                onclick="document.getElementById('spaceagent-widget-<?php echo $moduleId; ?>').classList.toggle('open');">
            <span class="icon-comments" aria-hidden="true"></span>
            <?php echo Text::_('MOD_SPACEAGENT_WIDGET_TITLE'); ?>
        </button>
        <div id="spaceagent-widget-<?php echo $moduleId; ?>" class="spaceagent-widget-panel">
            <div class="alert alert-info m-2">
                <?php echo Text::_('MOD_SPACEAGENT_NO_INSTANCE'); ?>
            </div>
        </div>
    <?php else : ?>
        <button class="btn btn-primary spaceagent-widget-toggle" type="button"
                onclick="document.getElementById('spaceagent-widget-<?php echo $moduleId; ?>').classList.toggle('open');">
            <span class="icon-comments" aria-hidden="true"></span>
            <?php echo Text::_('MOD_SPACEAGENT_WIDGET_TITLE'); ?>
        </button>
        <div id="spaceagent-widget-<?php echo $moduleId; ?>" class="spaceagent-widget-panel"
             style="width:<?php echo $width; ?>; height:<?php echo $height; ?>;">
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

<style>
.mod-spaceagent-widget { position: relative; }
.spaceagent-widget-toggle { border-radius: 50%; width: 56px; height: 56px; padding: 0; display: flex; align-items: center; justify-content: center; }
.spaceagent-widget-panel {
    position: fixed;
    bottom: 80px;
    right: 20px;
    z-index: 1050;
    background: #0d1628;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    overflow: hidden;
    display: none;
}
.spaceagent-widget-panel.open { display: block; }
@media (min-width: 768px) {
    .spaceagent-widget-panel { bottom: 90px; right: 30px; }
}
</style>
