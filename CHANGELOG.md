# Changelog

All notable changes to the Joomla Space Agent extension are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.1.0] - 2026-04-28

### Added
- **Comprehensive documentation overhaul** — README.md rewritten with full architecture overview, system dependency tables, feature matrix, configuration reference, and troubleshooting guide
- **Detailed SETUP.md** — 22-step installation guide covering server preparation, Node.js installation, dependency management, reverse proxy configuration, SSL setup, PM2 process management, Joomla extension installation, SSO secret synchronization, firewall rules, and testing procedures
- **Explicit dependency lists** — Full OS-level, Node.js, npm, Joomla, PHP, MySQL/MariaDB, and browser requirements documented with minimum and recommended versions
- **Nginx reverse proxy configuration** — Complete SSL-enabled Nginx site configuration with WebSocket support and security headers
- **PM2 ecosystem configuration** — Production-ready process manager setup with log rotation and memory limits
- **SSO security best practices** — Token generation, HMAC-SHA256 validation flow, secret rotation, and access control guidelines
- **Troubleshooting matrix** — Categorized symptom/cause/solution tables for installation, SSO, display, and server issues
- **Upgrade and uninstallation instructions** — Step-by-step procedures for both Joomla extension and Space Agent server
- **CHANGELOG.md** — This release history document

### Changed
- README.md structure reorganized with table of contents, architecture diagrams, and tabular configuration reference
- SETUP.md expanded from 8 steps to 22 steps with explicit dependency verification at each stage
- Configuration parameters now documented in full tables with types, defaults, and descriptions

---

## [1.0.0] - 2026-04-22

### Added
- Initial release of Joomla Space Agent extension
- `com_spaceagent` component — Full-page AI agent interface with admin dashboard for instance management
- `mod_spaceagent` module — Embeddable AI agent widget with default and compact layouts
- `plg_system_spaceagent` plugin — SSO authentication bridge, auto-provisioning, cleanup, profile tab, and asset injection
- HMAC-SHA256 token-based SSO between Joomla and Space Agent server
- Auto-provisioning of Space Agent instances on Joomla user registration
- Auto-cleanup of instances on Joomla user deletion
- Dark, Light, and Canvas theme support
- iframe and direct embed modes
- GNU GPL v2 license
- CREDITS.md attributing Space Agent (agent0ai) and Ymmude integration

---

[1.1.0]: https://github.com/piknar/joomla-space-agent/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/piknar/joomla-space-agent/releases/tag/v1.0.0
