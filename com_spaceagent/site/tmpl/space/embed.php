<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

$user   = Factory::getApplication()->getIdentity();
$userId = (int) $user->get('id');

// Detect if we are embedding via SSO auth URL (after sso_done redirect)
// This is critical for Chrome Storage Partitioning: the SSO auth URL
// sets the session cookie in the iframe storage partition.
$ssoEmbed = (strpos($this->embedUrl, '/api/joomla_sso') !== false);
$serverUrl = $this->params->get('server_url', '');

// Suppress chrome for embed mode
?>
<!DOCTYPE html>
<html lang="<?php echo $this->document->getLanguage(); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Text::_('COM_SPACEAGENT_EMBED_TITLE'); ?></title>
    <style>
        html, body { margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden; background: #050816; }
        #spaceagent-frame { width: 100%; height: 100%; border: none; }
    </style>
</head>
<body>
    <?php if ($this->needsSsoRedirect) : ?>
        <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;font-family:sans-serif;">
            <div style="text-align:center;">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden"><?php echo Text::_('COM_SPACEAGENT_LOADING'); ?></span>
                </div>
                <p class="mt-3"><?php echo Text::_('COM_SPACEAGENT_SSO_REDIRECTING'); ?></p>
            </div>
        </div>
        <script>
        (function() {
            'use strict';
            window.top.location.href = <?php echo json_encode($this->ssoRedirectUrl); ?>;
        })();
        </script>
    <?php elseif ($ssoEmbed) : ?>
        <!--
            SSO iframe embed: After top-level SSO redirect returned with sso_done=1,
            we embed the SSO auth URL as the iframe src. This ensures the session
            cookie is set in the iframe own storage partition (bypassing Chrome
            Storage Partitioning). SSO authenticates the user, sets the cookie,
            and redirects the iframe to the Space Agent root URL.
        -->
        <iframe
            id="spaceagent-frame"
            src="<?php echo $this->escape($this->embedUrl); ?>"
            allow="fullscreen; microphone; camera; clipboard-write"
            loading="eager"
            title="<?php echo Text::_('COM_SPACEAGENT_IFRAME_TITLE'); ?>">
        </iframe>
    <?php elseif (!$this->instance) : ?>
        <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;font-family:sans-serif;">
            <?php echo Text::_('COM_SPACEAGENT_NO_INSTANCE'); ?>
        </div>
    <?php else : ?>
        <iframe
            id="spaceagent-frame"
            src="<?php echo $this->escape($this->embedUrl); ?>"
            allow="fullscreen; microphone; camera; clipboard-write"
            loading="eager"
            title="<?php echo Text::_('COM_SPACEAGENT_IFRAME_TITLE'); ?>">
        </iframe>

        <script>
        (function() {
            'use strict';
            var frame = document.getElementById('spaceagent-frame');
            var serverUrl = <?php echo json_encode($serverUrl); ?>;

            window.addEventListener('message', function(e) {
                if (!serverUrl.startsWith(e.origin)) return;
                if (e.data && e.data.type === 'spaceagent:resize' && e.data.height && frame) {
                    frame.style.height = e.data.height + 'px';
                }
            });

            if (frame && frame.contentWindow) {
                frame.addEventListener('load', function() {
                    frame.contentWindow.postMessage({
                        type: 'joomla:ready',
                        userId: <?php echo $userId; ?>,
                        theme: <?php echo json_encode($this->escape($this->params->get('default_theme', 'dark'))); ?>
                    }, serverUrl);
                });
            }
        })();
        </script>
    <?php endif; ?>
</body>
</html>
