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

// Detect if we're embedding via SSO auth URL (after sso_done redirect)
// This is critical for Chrome's Storage Partitioning: the SSO auth URL
// sets the session cookie in the iframe's own storage partition,
// bypassing third-party cookie blocking.
$ssoEmbed = (strpos($this->embedUrl, '/api/joomla_sso') !== false);
$serverUrl = $this->params->get('server_url', '');
?>

<div class="com-spaceagent space-wrapper">
    <?php if ($this->needsSsoRedirect) : ?>
        <!--
            SSO redirect required.
            We must redirect the TOP-LEVEL browser window to the SSO URL.
            This ensures the session cookie is set in a first-party context
            (space.ymmude.com), not blocked by Chrome's third-party cookie policy.
            After SSO, Space Agent redirects back here with sso_done=1.
        -->
        <div class="spaceagent-sso-redirect" style="display:flex;align-items:center;justify-content:center;min-height:300px;">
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
            // Redirect top-level browser window to SSO URL for first-party cookie
            window.top.location.href = <?php echo json_encode($this->ssoRedirectUrl); ?>;
        })();
        </script>
    <?php elseif ($ssoEmbed) : ?>
        <!--
            SSO iframe embed: After top-level SSO redirect returned with sso_done=1,
            we embed the SSO auth URL as the iframe src. This ensures the session
            cookie is set in the iframe's own storage partition (bypassing Chrome's
            Storage Partitioning). SSO authenticates the user, sets the cookie,
            and redirects the iframe to the Space Agent root URL.
        -->
        <div class="spaceagent-embed-container" style="width:100%; height:<?php echo $this->escape($this->params->get('iframe_height', '100vh')); ?>;">
            <iframe
                id="spaceagent-frame"
                src="<?php echo $this->escape($this->embedUrl); ?>"
                style="width:100%; height:100%; border:none;"
                allow="fullscreen; microphone; camera; clipboard-write"
                loading="eager"
                title="<?php echo Text::_('COM_SPACEAGENT_IFRAME_TITLE'); ?>">
            </iframe>
        </div>
    <?php elseif (!$this->instance) : ?>
        <div class="alert alert-warning">
            <h4><?php echo Text::_('COM_SPACEAGENT_NO_INSTANCE'); ?></h4>
            <p><?php echo Text::_('COM_SPACEAGENT_NO_INSTANCE_DESC'); ?></p>
        </div>
    <?php else : ?>
        <div class="spaceagent-embed-container" style="width:100%; height:<?php echo $this->escape($this->params->get('iframe_height', '100vh')); ?>;">
            <iframe
                id="spaceagent-frame"
                src="<?php echo $this->escape($this->embedUrl); ?>"
                style="width:100%; height:100%; border:none;"
                allow="fullscreen; microphone; camera; clipboard-write"
                loading="eager"
                title="<?php echo Text::_('COM_SPACEAGENT_IFRAME_TITLE'); ?>">
            </iframe>
        </div>

        <script>
        (function() {
            'use strict';
            var frame = document.getElementById('spaceagent-frame');
            var serverUrl = <?php echo json_encode($serverUrl); ?>;

            window.addEventListener('message', function(e) {
                if (!serverUrl.startsWith(e.origin)) return;

                // Handle space-agent postMessage events
                if (e.data && e.data.type) {
                    switch (e.data.type) {
                        case 'spaceagent:ready':
                            console.log('[Space Agent] Ready');
                            break;
                        case 'spaceagent:resize':
                            if (e.data.height && frame) {
                                frame.style.height = e.data.height + 'px';
                            }
                            break;
                        case 'spaceagent:navigate':
                            if (e.data.url) {
                                window.location.href = e.data.url;
                            }
                            break;
                    }
                }
            });

            // Notify iframe when parent is ready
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
</div>
