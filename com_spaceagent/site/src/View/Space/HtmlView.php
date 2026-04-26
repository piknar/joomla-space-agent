<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_spaceagent
 *
 * @copyright   (C) 2026 Ymmude (ymmude.com). All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Spaceagent\Site\View\Space;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

/**
 * Space HTML view class.
 *
 * SSO Flow (iframe-embedded SSO auth):
 * Chrome's Storage Partitioning blocks third-party cookies in iframes,
 * even with SameSite=None. To work around this:
 *
 * 1. User visits "My Space" page (no sso_done)
 * 2. Template redirects top-level browser to SSO URL → sets cookie in top-level partition
 * 3. SSO redirects back to Joomla with sso_done=1
 * 4. Template renders iframe with SSO AUTH URL as src (NOT bare server URL)
 * 5. SSO authenticates within iframe's first-party context → sets cookie in iframe partition
 * 6. SSO redirects iframe to Space Agent root → authenticated UI shown
 */
class HtmlView extends BaseHtmlView
{
    protected ?object $instance = null;
    protected $params;
    protected string $embedUrl = '';
    protected bool $needsSsoRedirect = false;
    protected string $ssoRedirectUrl = '';

    public function display($tpl = null): void
    {
        $app   = Factory::getApplication();
        $user  = $app->getIdentity();
        $userId = (int) $user->get('id');
        $input = $app->getInput();

        $this->params = ComponentHelper::getParams('com_spaceagent');

        if (!$userId && $this->params->get('require_login', 1)) {
            throw new \Exception(Text::_('COM_SPACEAGENT_ERROR_MUST_BE_LOGGED_IN'), 403);
        }

        // Build server URL
        $serverUrl = rtrim(
            $this->params->get('server_url', ''),
            '/'
        );

        // Check if returning from SSO (sso_done=1 in URL)
        $ssoDone = $input->get('sso_done', 0, 'int');

        // SSO redirect on EVERY visit (unless we just came back from SSO)
        if ($serverUrl && $userId && !$ssoDone) {
            $secret = $this->params->get('sso_secret', '');

            if ($secret) {
                $this->ssoRedirectUrl = $this->buildSsoUrl($serverUrl, $user->username);

                if ($this->params->get('embed_mode', 'iframe') === 'iframe') {
                    $this->needsSsoRedirect = true;
                    $this->embedUrl = $serverUrl;
                    $this->prepareDocument();
                    parent::display($tpl);
                    return;
                } else {
                    $app->redirect($this->ssoRedirectUrl);
                    return;
                }
            }
        }

        // After SSO redirect, get/create the instance
        $model = $this->getModel();
        $this->instance = $userId ? $model->getUserInstance($userId) : null;

        // Auto-create if enabled and no instance exists
        if (!$this->instance && $userId && $this->params->get('auto_create', 1)) {
            $newId = $model->createInstance($userId);
            if ($newId) {
                $this->instance = $model->getUserInstance($userId);
            }
        }

        if ($serverUrl) {
            // After SSO redirect (sso_done=1), use SSO auth URL as iframe src.
            // This ensures the session cookie is set in the iframe's own storage
            // partition, bypassing Chrome's third-party cookie blocking.
            // The SSO endpoint authenticates the user and redirects the iframe
            // to the Space Agent root URL.
            $secret = $this->params->get('sso_secret', '');
            if ($secret && $userId && $ssoDone && $this->params->get('embed_mode', 'iframe') === 'iframe') {
                $this->embedUrl = $this->buildIframeSsoUrl($serverUrl, $user->username);
            } else {
                $this->embedUrl = $serverUrl;
            }
        }

        $this->prepareDocument();
        parent::display($tpl);
    }

    /**
     * Build SSO URL for top-level redirect (sets cookie in top-level partition).
     */
    protected function buildSsoUrl(string $serverUrl, string $username): string
    {
        $secret    = $this->params->get('sso_secret', '');
        $timestamp = (string) (time() * 1000);

        if ($secret) {
            $signature = hash_hmac('sha256', $username . ':' . $timestamp, $secret);

            $uri = Uri::getInstance();
            $uri->delVar('sso_done');
            $returnUrl = $uri->toString();
            $separator = (strpos($returnUrl, '?') !== false) ? '&' : '?';
            $returnUrl .= $separator . 'sso_done=1';
            $encodedReturn = urlencode($returnUrl);

            return $serverUrl . '/api/joomla_sso?username=' . urlencode($username)
                . '&timestamp=' . urlencode($timestamp)
                . '&signature=' . urlencode($signature)
                . '&return_url=' . $encodedReturn;
        }

        return $serverUrl;
    }

    /**
     * Build SSO URL for iframe embedding (sets cookie in iframe's storage partition).
     *
     * This is CRITICAL for Chrome's Storage Partitioning:
     * The top-level SSO redirect sets a cookie in the top-level partition,
     * but the iframe needs a cookie in its own partition. By using the SSO URL
     * as the iframe src, the SSO request happens within the iframe's browsing
     * context, and the Set-Cookie header is stored in the correct partition.
     *
     * The return_url is set to the Space Agent root so the iframe redirects
     * to the app after authentication.
     */
    protected function buildIframeSsoUrl(string $serverUrl, string $username): string
    {
        $secret    = $this->params->get('sso_secret', '');
        $timestamp = (string) (time() * 1000);

        if ($secret) {
            $signature = hash_hmac('sha256', $username . ':' . $timestamp, $secret);

            // Return URL is the Space Agent root - SSO redirects the iframe here
            // after setting the session cookie in the iframe's storage partition
            $returnUrl = $serverUrl . '/';
            $encodedReturn = urlencode($returnUrl);

            return $serverUrl . '/api/joomla_sso?username=' . urlencode($username)
                . '&timestamp=' . urlencode($timestamp)
                . '&signature=' . urlencode($signature)
                . '&return_url=' . $encodedReturn;
        }

        return $serverUrl;
    }

    protected function prepareDocument(): void
    {
        $document = Factory::getApplication()->getDocument();
        $document->setTitle(Text::_('COM_SPACEAGENT_SPACE_TITLE'));
    }
}
