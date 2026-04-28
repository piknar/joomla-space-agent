# Joomla Space Agent

[![Joomla 6](https://img.shields.io/badge/Joomla-5.x--6.x-blue?logo=joomla)](https://www.joomla.org)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1+-purple?logo=php)](https://www.php.net)
[![Node.js 20+](https://img.shields.io/badge/Node.js-20+-green?logo=node.js)](https://nodejs.org)
[![License: GPL v2](https://img.shields.io/badge/License-GPL_v2-red.svg)](https://www.gnu.org/licenses/gpl-2.0)

> Integrate [agent0ai's Space Agent](https://github.com/agent0ai/space-agent) — a browser-first AI agent runtime — directly into your Joomla 6 site. Give every Joomla user their own personal, persistent AI agent instance with seamless single sign-on (SSO) authentication.

---

## Table of Contents

- [What Is Joomla Space Agent?](#what-is-joomla-space-agent)
- [Architecture Overview](#architecture-overview)
- [Features](#features)
- [System Requirements & Dependencies](#system-requirements--dependencies)
- [Quick Start](#quick-start)
- [Full Installation Guide](#full-installation-guide)
- [Configuration Reference](#configuration-reference)
- [SSO & Security](#sso--security)
- [Troubleshooting](#troubleshooting)
- [Credits & License](#credits--license)
- [Support](#support)

---

## What Is Joomla Space Agent?

Joomla Space Agent is a **three-part Joomla extension package** that bridges the gap between your Joomla 6 user base and the powerful [Space Agent](https://space-agent.ai) AI runtime. Instead of managing separate AI accounts, your Joomla users get an AI agent instance provisioned automatically — all tied to their existing Joomla login.

**Typical Use Cases:**
- Give every registered user a private AI workspace
- Embed an AI chat widget in your Joomla sidebar or footer
- Provide an admin dashboard to monitor and manage all user instances
- Auto-provision AI instances on user registration
- Seamless SSO — users never leave your Joomla site

---

## Architecture Overview

The extension is delivered as a single **Joomla Package** (`pkg_spaceagent.zip`) containing three coordinated extensions:

```
pkg_spaceagent (Package — installs all three below)
├── com_spaceagent (Component)
│   ├── Admin Dashboard → Instance management, global configuration
│   └── Site Interface → User's personal full-page AI agent
├── mod_spaceagent (Module)
│   ├── Default Layout → Full iframe embed in any module position
│   └── Widget Layout → Compact floating/chat-style widget
└── plg_system_spaceagent (System Plugin)
    ├── SSO Authentication Bridge → HMAC-SHA256 token signing
    ├── Runtime Asset Injection → CSS/JS on Space Agent pages
    ├── Auto-Provisioning → Creates instances on user registration
    ├── Cleanup on Delete → Removes instances when users are deleted
    └── Profile Tab → Adds Space Agent settings to user profile
```

**Runtime Flow:**
```
┌─────────────┐     ┌──────────────────┐     ┌──────────────────┐
│ Joomla User │────▶│ Joomla Space     │────▶│ Space Agent      │
│ (logged in) │ SSO │ Agent Extension  │────▶│ Node.js Server   │
└─────────────┘     └──────────────────┘     └──────────────────┘
                          │
                          ▼
                   ┌─────────────┐
                   │ MariaDB /   │
                   │ MySQL       │
                   │ (instances) │
                   └─────────────┘
```

---

## Features

| Feature | Description | Extension |
|---------|-------------|-----------|
| **Full-Page Agent** | Dedicated component page with iframe-embedded Space Agent | `com_spaceagent` |
| **Module Widget** | Embed AI agent in any module position (sidebar, footer, floating) | `mod_spaceagent` |
| **Admin Dashboard** | Manage all user instances: view, edit, delete, create | `com_spaceagent` |
| **SSO Authentication** | HMAC-SHA256 signed tokens, no separate passwords | `plg_system_spaceagent` |
| **Auto-Provisioning** | Automatically create agent instances when users register | `plg_system_spaceagent` |
| **Auto-Cleanup** | Remove agent instances when Joomla users are deleted | `plg_system_spaceagent` |
| **Profile Integration** | Space Agent tab in Joomla user profile settings | `plg_system_spaceagent` |
| **Theme Support** | Dark, Light, and Canvas themes | All |
| **Embed Modes** | iframe (default) or direct (advanced) | `com_spaceagent` |
| **Instance Management** | Per-user, per-instance configuration and storage | `com_spaceagent` |
| **Responsive** | Works on desktop, tablet, and mobile | All |

---

## System Requirements & Dependencies

### Joomla Server Requirements

| Requirement | Minimum Version | Recommended | Notes |
|-------------|-----------------|-------------|-------|
| **Joomla** | 5.0 | 6.x | Tested on Joomla 6 |
| **PHP** | 8.1 | 8.2+ | Namespaces, typed properties, match expressions |
| **MySQL** | 5.7 | 8.0+ | `JSON` column type support |
| **MariaDB** | 10.3 | 10.6+ | Full compatibility |
| **Web Server** | Apache 2.4 / Nginx 1.18 | Latest | `mod_rewrite` or equivalent |
| **SSL/TLS** | Valid certificate | Let's Encrypt | Required for iframe SSO |

### Space Agent Backend Server Requirements

| Requirement | Minimum Version | Recommended | Notes |
|-------------|-----------------|-------------|-------|
| **Node.js** | 20.0 | 22 LTS | `space-agent` requires Node 20+ |
| **npm** | 10.0 | Latest | Bundled with Node.js installer |
| **Git** | 2.30 | Latest | For cloning space-agent repository |
| **PM2** | 5.0 | Latest | Process manager for production |
| **OS** | Ubuntu 22.04, Debian 12 | Ubuntu 24.04 LTS | Other Linux distros supported |
| **RAM** | 2 GB | 4 GB+ | For Node.js + database |
| **Storage** | 10 GB | 20 GB+ | Space Agent + user data |

### Node.js npm Dependencies (Space Agent Server)

```bash
# Core dependencies (installed via `npm install` in space-agent repo)
npm install

# Required for Joomla SSO bridge
npm install bcryptjs mysql2

# Optional: native git bindings (for advanced features)
npm install nodegit  # optionalDependency in space-agent
```

**Full dependency list from `space-agent` `package.json`:**
- `archiver` ^7.0.1 — ZIP packaging
- `bcryptjs` ^3.0.3 — Password hashing (required for SSO)
- `electron-updater` ^6.8.3 — Desktop app updates
- `isomorphic-git` ^1.37.4 — Git operations in browser
- `mysql2` ^3.22.2 — MySQL/MariaDB driver (required for SSO)
- `tar-stream` ^3.1.8 — TAR streaming
- `nodegit` ^0.27.0 — Optional native Git bindings

### Browser Requirements

- Chrome 120+, Firefox 121+, Safari 17+, Edge 120+
- JavaScript enabled
- Third-party cookies allowed (for iframe SSO)
- LocalStorage / IndexedDB support (for agent state persistence)

---

## Quick Start

> For production setups, follow the [Full Installation Guide](#full-installation-guide) below.

```bash
# 1. Install the Space Agent Node.js server
git clone https://github.com/agent0ai/space-agent.git /opt/space-agent
cd /opt/space-agent
npm install
npm install bcryptjs mysql2

# 2. Download and install the Joomla package
#    → Get `pkg_spaceagent.zip` from [Releases](https://github.com/piknar/joomla-space-agent/releases)
#    → Install via Joomla Admin: System → Install → Extensions

# 3. Configure the component
#    → Components → Space Agent → Options
#    → Set Server URL and SSO Secret

# 4. Deploy SSO endpoints
#    → Copy `joomla_sso.js` and `joomla_login.js` to `/opt/space-agent/server/api/`

# 5. Start the server
node /opt/space-agent/space serve
```

---

## Full Installation Guide

See [**SETUP.md**](SETUP.md) for the complete, step-by-step installation and configuration guide covering:

- Server preparation and OS-level dependencies
- Node.js and npm installation
- Space Agent server clone and configuration
- Joomla extension package installation
- MySQL/MariaDB database setup
- SSO endpoint deployment and secret configuration
- Nginx/Apache reverse proxy setup
- SSL certificate configuration
- PM2 process manager setup for production
- Firewall and security hardening
- Testing and verification steps
- Troubleshooting common issues

---

## Configuration Reference

### Component Parameters (`com_spaceagent`)

Navigate to **Components → Space Agent → Options**:

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `server_url` | URL | `http://localhost:8082` | Space Agent server URL (must be HTTPS in production) |
| `sso_secret` | Password | *(empty)* | Shared HMAC secret — must match `joomla_sso.js` config |
| `default_theme` | List | `dark` | Default UI theme: `dark`, `light`, or `canvas` |
| `require_login` | Radio | `Yes` | Only allow authenticated Joomla users |
| `auto_create` | Radio | `Yes` | Auto-provision instances on user registration |
| `api_key` | Password | *(empty)* | Alternative API key for token fallback |
| `embed_mode` | List | `iframe` | `iframe` (sandboxed) or `direct` (advanced) |
| `iframe_height` | Text | `100vh` | Default iframe height CSS value |

### Module Parameters (`mod_spaceagent`)

Navigate to **Extensions → Modules → Space Agent**:

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `layout` | Module Layout | `default` | `default` (full iframe) or `widget` (compact) |
| `instance_id` | Number | `0` | Specific instance to display (0 = auto-detect) |
| `width` | Text | `100%` | Module width CSS value |
| `height` | Text | `400px` | Module height CSS value |
| `theme` | List | *(default)* | Theme override: `dark`, `light`, `canvas` |
| `auto_create` | Radio | `Yes` | Auto-create instance if none exists |

### Plugin Parameters (`plg_system_spaceagent`)

Navigate to **Extensions → Plugins → System - Space Agent**:

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `inject_assets` | Radio | `Yes` | Inject resize handler JS on agent pages |
| `auto_create_instance` | Radio | `Yes` | Auto-provision on user registration |
| `cleanup_on_delete` | Radio | `Yes` | Remove instance data when user deleted |
| `profile_tab` | Radio | `Yes` | Add Space Agent tab to user profile |

---

## SSO & Security

The extension uses **HMAC-SHA256 signed tokens** for secure single sign-on between Joomla and the Space Agent server:

1. When a user accesses a Space Agent page, the plugin generates a token:
   ```php
   $payload = base64_encode(json_encode(['uid' => $userId, 'ts' => time()]));
   $token = $payload . '.' . hash_hmac('sha256', $payload, $ssoSecret);
   ```

2. The token is passed to the Space Agent server via query parameter: `?token=...&uid=...`

3. The Space Agent server validates the HMAC signature using the shared secret in `joomla_sso.js`

4. Upon validation, the server provisions (if needed) and logs the user into their instance

**Security Best Practices:**
- Generate a strong random SSO secret (minimum 256 bits / 32 bytes)
- Store the secret in `joomla_sso.js` on the server, never in client-side code
- Use HTTPS for all Space Agent traffic
- Set short token expiry on the server side (recommended: 24 hours)
- Rotate the SSO secret periodically
- Restrict `joomla_sso.js` and `joomla_login.js` to local filesystem access only

---

## Troubleshooting

| Symptom | Likely Cause | Solution |
|---------|-------------|----------|
| **"Could not authenticate"** | SSO secret mismatch | Verify secrets match in Joomla component and `joomla_sso.js` |
| **Blank iframe / white screen** | CORS, mixed content, or server down | Check browser console; ensure HTTPS; verify server is running |
| **User not created in Space Agent** | `auto_create` disabled | Enable in component options; verify `joomla_login.js` is deployed |
| **Module not displaying** | Unpublished / wrong position | Publish module; assign to valid menu item; check permissions |
| **Installation fails** | Joomla version too old | Upgrade to Joomla 5.0+; verify PHP 8.1+ |
| **Database errors** | SQL install failed | Check MySQL/MariaDB version; review `#__spaceagent_instances` table |
| **Theme not applying** | Browser cache | Hard refresh (Ctrl+Shift+R); clear Joomla cache |

---

## Credits & License

- **Space Agent Runtime** by [Jan Tomasek](https://agent-zero.ai) and the [agent0ai](https://github.com/agent0ai) team — the browser-first AI agent platform
- **Joomla Extension** by [Ymmude](https://ymmude.com) — Joomla CMS integration and packaging
- **License**: [GNU General Public License v2.0 or later](LICENSE)

---

## Support

- 🐛 **Bug Reports & Issues**: [GitHub Issues](https://github.com/piknar/joomla-space-agent/issues)
- 📖 **Documentation**: [https://ymmude.com](https://ymmude.com)
- 🌐 **Space Agent**: [https://space-agent.ai](https://space-agent.ai)
- 💬 **Agent Zero Framework**: [https://agent-zero.ai](https://agent-zero.ai)

---

<p align="center">
  <sub>Built with ❤️ by <a href="https://ymmude.com">Ymmude</a> for the <a href="https://agent-zero.ai">Agent Zero</a> ecosystem.</sub>
</p>
