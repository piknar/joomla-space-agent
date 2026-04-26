# Joomla Space Agent

[![Joomla 6](https://img.shields.io/badge/Joomla-6.x-blue?logo=joomla)](https://www.joomla.org)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1+-purple?logo=php)](https://www.php.net)
[![License: GPL v2](https://img.shields.io/badge/License-GPL_v2-red.svg)](https://www.gnu.org/licenses/gpl-2.0)

Integrate [agent0ai's Space Agent](https://github.com/agent0ai/space-agent) AI runtime directly into Joomla 6. Give every Joomla user their own personal AI agent instance.

## Features
- **Component (`com_spaceagent`)** - Full-page AI agent interface with admin management dashboard
- **Module (`mod_spaceagent`)** - Embed AI agent in any module position (sidebar, footer, floating widget)
- **System Plugin (`plg_system_spaceagent`)** - Deep integration: SSO bridge, auto-provisioning, asset injection
- **SSO Integration** - HMAC-SHA256 signed tokens for secure Joomla-to-space-agent authentication
- **Auto-Provisioning** - Automatically create space-agent instances on user registration
- **Instance Management** - Admin dashboard to monitor, create, edit, and delete user instances
- **Configurable** - Set server URL, SSO secret, require login, auto-create settings

## Requirements
- Joomla 5.x or 6.x
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.3+
- Node.js 20+ (for the space-agent backend server)
- A running [space-agent.ai](https://github.com/agent0ai/space-agent) server

## Architecture Overview
The extension uses a **package** approach with three extensions working in concert:

```
pkg_spaceagent (Package)
├── com_spaceagent (Component)
│   ├── Admin Dashboard (instance management, configuration)
│   └── Site Interface (user's personal space-agent)
├── mod_spaceagent (Module)
│   ├── Default Layout (full iframe embed)
│   └── Widget Layout (compact embed)
└── plg_system_spaceagent (System Plugin)
    ├── SSO Authentication Bridge
    ├── Runtime Asset Injection
    └── User Lifecycle Hooks
```

## Quick Installation
1. Install the space-agent.ai Node.js server (see [SETUP.md](SETUP.md))
2. Download the `pkg_spaceagent.zip` from releases
3. Go to **System → Install → Extensions** in Joomla admin
4. Upload and install the package
5. Configure the component parameters
6. Deploy SSO endpoint files to your space-agent server
7. Test the integration

## Configuration
Navigate to **Components → Space Agent → Options** to configure:
- **Server URL**: URL of your space-agent.ai server (e.g., `https://space-agent.example.com`)
- **SSO Secret**: Shared secret for HMAC token signing (must match `joomla_sso.js` config)
- **Require Login**: Restrict access to authenticated Joomla users only
- **Auto-Create**: Automatically provision instances for new users

## SSO Setup
The plugin uses HMAC-SHA256 tokens for secure single sign-on between Joomla and space-agent. See [SETUP.md](SETUP.md) for detailed instructions.

## Credits
- **Space Agent** by Jan Tomasek and the [agent0ai](https://github.com/agent0ai) team — the browser-first AI agent runtime
- **Joomla Extension** by [Ymmude](https://ymmude.com) — Joomla CMS integration
- **License**: GNU General Public License v2.0 or later

## Support
- GitHub Issues: [https://github.com/piknar/joomla-space-agent/issues](https://github.com/piknar/joomla-space-agent/issues)
- Documentation: [https://ymmude.com](https://ymmude.com)
