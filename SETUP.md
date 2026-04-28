# Setup Guide: Joomla Space Agent Extension

> Complete step-by-step installation guide for integrating [Space Agent](https://github.com/agent0ai/space-agent) into Joomla 5/6 with single sign-on (SSO) authentication.

---

## Table of Contents

- [Prerequisites & System Requirements](#prerequisites--system-requirements)
- [Part A: Prepare the Space Agent Backend Server](#part-a-prepare-the-space-agent-backend-server)
  - [Step 1 — Operating System Dependencies](#step-1--operating-system-dependencies)
  - [Step 2 — Install Node.js and npm](#step-2--install-nodejs-and-npm)
  - [Step 3 — Clone and Install Space Agent](#step-3--clone-and-install-space-agent)
  - [Step 4 — Install SSO Bridge Dependencies](#step-4--install-sso-bridge-dependencies)
  - [Step 5 — Configure Space Agent Server](#step-5--configure-space-agent-server)
  - [Step 6 — Deploy SSO Endpoints](#step-6--deploy-sso-endpoints)
  - [Step 7 — Start Space Agent Server](#step-7--start-space-agent-server)
  - [Step 8 — Reverse Proxy & SSL (Production)](#step-8--reverse-proxy--ssl-production)
  - [Step 9 — Process Manager (PM2)](#step-9--process-manager-pm2)
- [Part B: Install the Joomla Extension](#part-b-install-the-joomla-extension)
  - [Step 10 — Download the Package](#step-10--download-the-package)
  - [Step 11 — Install in Joomla](#step-11--install-in-joomla)
  - [Step 12 — Enable Module and Plugin](#step-12--enable-module-and-plugin)
  - [Step 13 — Verify Database Tables](#step-13--verify-database-tables)
- [Part C: Configure Joomla Space Agent](#part-c-configure-joomla-space-agent)
  - [Step 14 — Component Options](#step-14--component-options)
  - [Step 15 — Module Configuration](#step-15--module-configuration)
  - [Step 16 — Plugin Configuration](#step-16--plugin-configuration)
- [Part D: Security & SSO Setup](#part-d-security--sso-setup)
  - [Step 17 — Generate SSO Secret](#step-17--generate-sso-secret)
  - [Step 18 — Synchronize Secrets](#step-18--synchronize-secrets)
  - [Step 19 — Firewall & Access Control](#step-19--firewall--access-control)
- [Part E: Testing & Verification](#part-e-testing--verification)
  - [Step 20 — Test SSO Authentication](#step-20--test-sso-authentication)
  - [Step 21 — Test Auto-Provisioning](#step-21--test-auto-provisioning)
  - [Step 22 — Test Module Widget](#step-22--test-module-widget)
- [Troubleshooting](#troubleshooting)
- [Upgrading](#upgrading)
- [Uninstallation](#uninstallation)

---

## Prerequisites & System Requirements

Before beginning, ensure you have access to:

| Resource | Minimum Spec | Recommended |
|----------|-------------|-------------|
| **Joomla Server** | PHP 8.1, MySQL 5.7, Apache 2.4 | PHP 8.2, MariaDB 10.6, Nginx 1.24 |
| **Space Agent Server** | 2 vCPU, 2 GB RAM, 10 GB disk | 2 vCPU, 4 GB RAM, 20 GB SSD |
| **SSL Certificate** | Self-signed (dev only) | Let's Encrypt or commercial (production) |
| **Domain Names** | 1 subdomain for Space Agent | Separate domain or subdomain with DNS A record |
| **User Access** | Root or sudo on Space Agent server | Full admin in Joomla backend |

> ⚠️ **Important**: Both Joomla and the Space Agent server must be served over **HTTPS** in production. Mixed HTTP/HTTPS content will block iframe loading in modern browsers.

---

## Part A: Prepare the Space Agent Backend Server

These steps run on your backend server (e.g., `space-agent.example.com`).

### Step 1 — Operating System Dependencies

Update your system and install base dependencies:

```bash
# Ubuntu / Debian
sudo apt update && sudo apt upgrade -y
sudo apt install -y curl git build-essential ca-certificates gnupg lsb-release

# Install common build tools (for optional native dependencies)
sudo apt install -y python3 make g++ libssl-dev pkg-config

# Verify Git version (2.30+ required)
git --version
```

**Required OS packages summary:**
- `curl` — Download scripts and verify endpoints
- `git` ≥ 2.30 — Clone repositories
- `build-essential` — Compile optional native modules (nodegit)
- `ca-certificates` — HTTPS trust chain
- `python3`, `make`, `g++`, `libssl-dev`, `pkg-config` — Native build toolchain for bcrypt/nodegit

---

### Step 2 — Install Node.js and npm

Space Agent requires **Node.js 20+** and **npm 10+**.

```bash
# Add NodeSource repository for Node.js 22 LTS
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -

# Install Node.js and npm
sudo apt install -y nodejs

# Verify versions
node --version   # Expected: v22.x.x or higher
npm --version    # Expected: 10.x.x or higher
```

> **Alternative**: If you prefer `nvm` (Node Version Manager):
> ```bash
> curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash
> source ~/.bashrc
> nvm install 22
> nvm use 22
> node --version
> ```

---

### Step 3 — Clone and Install Space Agent

```bash
# Create installation directory
sudo mkdir -p /opt/space-agent
sudo chown $USER:$USER /opt/space-agent

# Clone the repository
git clone https://github.com/agent0ai/space-agent.git /opt/space-agent
cd /opt/space-agent

# Install all core dependencies
npm install

# Verify installation
node --version
npm list --depth=0
```

**What `npm install` installs (core dependencies):**
- `archiver@^7.0.1` — ZIP file packaging for exports
- `bcryptjs@^3.0.3` — Password hashing for user authentication
- `electron-updater@^6.8.3` — Auto-updater for desktop builds
- `isomorphic-git@^1.37.4` — Git operations running in browser/Node
- `mysql2@^3.22.2` — MySQL/MariaDB database driver
- `tar-stream@^3.1.8` — TAR archive streaming

---

### Step 4 — Install SSO Bridge Dependencies

The Joomla SSO bridge requires two additional npm packages on the Space Agent server:

```bash
cd /opt/space-agent

# Required for password verification during SSO
npm install bcryptjs

# Required for database connectivity from SSO endpoints
npm install mysql2

# Optional: Native Git bindings (only needed for advanced Git features)
npm install nodegit
```

> **Note**: `nodegit` compiles native C++ bindings. If compilation fails, the optional dependency is not critical for Joomla SSO functionality. Space Agent will fall back to `isomorphic-git` (pure JavaScript).

---

### Step 5 — Configure Space Agent Server

Create a local configuration file:

```bash
cd /opt/space-agent

# Copy the default config template
cp server/config.js server/config.local.js

# Edit with your settings
nano server/config.local.js
```

**Minimal production configuration** (`server/config.local.js`):

```javascript
module.exports = {
  // Server binding
  host: '127.0.0.1',      // Bind to localhost (Nginx reverse proxy will expose externally)
  port: 3000,             // Internal port — Nginx will proxy to this

  // Base URL (used for redirects and iframe src)
  base: 'https://space-agent.example.com',

  // SSL is handled by Nginx reverse proxy; disable internal SSL
  ssl: false,

  // Logging
  log: {
    level: 'info',        // 'debug', 'info', 'warn', 'error'
    file: '/var/log/space-agent/app.log'
  },

  // Database (optional — for advanced features)
  database: {
    host: 'localhost',
    port: 3306,
    user: 'spaceagent_db',
    password: 'your-secure-db-password',
    database: 'spaceagent'
  },

  // Session and security
  session: {
    secret: 'your-random-session-secret-min-64-chars-long-for-security',
    maxAge: 86400000        // 24 hours in milliseconds
  },

  // Allow iframe embedding from your Joomla domain
  cors: {
    origin: ['https://www.example.com', 'https://example.com'],
    credentials: true
  }
};
```

> **Critical**: The `base` URL must match the URL you configure in Joomla's `server_url` component parameter exactly (including `https://` and no trailing slash).

---

### Step 6 — Deploy SSO Endpoints

Copy the SSO sample files from the Joomla extension into your Space Agent server:

```bash
# If you downloaded the Joomla extension ZIP, extract the API samples:
# (These are typically in the release assets or docs/ folder of the repo)

# Deploy the SSO validation endpoint
cp /path/to/joomla_sso.js /opt/space-agent/server/api/joomla_sso.js

# Deploy the user provisioning/login endpoint
cp /path/to/joomla_login.js /opt/space-agent/server/api/joomla_login.js
```

**Edit `joomla_sso.js` to set the shared secret:**

```bash
nano /opt/space-agent/server/api/joomla_sso.js
```

Locate the configuration section and set:

```javascript
const CONFIG = {
  // Must exactly match the SSO Secret in Joomla → Components → Space Agent → Options
  SSO_SECRET: 'your-very-strong-random-secret-here-min-32-bytes',

  // Token validity window (seconds)
  TOKEN_MAX_AGE: 86400,  // 24 hours

  // Joomla site origin for CORS validation
  ALLOWED_ORIGINS: ['https://www.example.com']
};
```

> **Security tip**: Generate the secret with `openssl rand -hex 32` and store it in a file with restricted permissions:
> ```bash
> sudo chmod 600 /opt/space-agent/server/api/joomla_sso.js
> ```

---

### Step 7 — Start Space Agent Server

**Development / testing:**

```bash
cd /opt/space-agent
node space serve

# Or with explicit config:
node space serve --config server/config.local.js
```

Verify the server is running:

```bash
curl http://127.0.0.1:3000/api/health  # Or whatever health endpoint exists
curl -I http://127.0.0.1:3000/
```

You should see the Space Agent index page or API responses.

---

### Step 8 — Reverse Proxy & SSL (Production)

For production, use **Nginx** as a reverse proxy with SSL termination:

```bash
# Install Nginx
sudo apt install -y nginx

# Install Certbot for Let's Encrypt
sudo apt install -y certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d space-agent.example.com
```

**Nginx site configuration** (`/etc/nginx/sites-available/space-agent`):

```nginx
server {
    listen 80;
    server_name space-agent.example.com;
    return 301 https://$server_name$request_uri;  # Redirect HTTP to HTTPS
}

server {
    listen 443 ssl http2;
    server_name space-agent.example.com;

    # SSL certificates (managed by Certbot)
    ssl_certificate /etc/letsencrypt/live/space-agent.example.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/space-agent.example.com/privkey.pem;

    # Modern SSL configuration
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers 'ECDHE-ECDSA-AES128-GCM-SHA256:ECDHE-RSA-AES128-GCM-SHA256';
    ssl_prefer_server_ciphers off;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # Proxy to Space Agent Node.js server
    location / {
        proxy_pass http://127.0.0.1:3000;
        proxy_http_version 1.1;

        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;

        # WebSocket support (if Space Agent uses WebSockets)
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";

        # Timeouts
        proxy_connect_timeout 60s;
        proxy_send_timeout 60s;
        proxy_read_timeout 60s;
    }
}
```

Enable the site:

```bash
sudo ln -s /etc/nginx/sites-available/space-agent /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

### Step 9 — Process Manager (PM2)

For production uptime and auto-restart, use **PM2**:

```bash
# Install PM2 globally
sudo npm install -g pm2

# Start Space Agent with PM2
cd /opt/space-agent
pm2 start "node space serve" --name space-agent

# Save PM2 configuration
pm2 save

# Enable PM2 startup on boot
pm2 startup systemd
# (Run the command PM2 outputs, typically:)
sudo env PATH=$PATH:/usr/bin pm2 startup systemd -u $USER --hp $HOME

# Check status
pm2 status
pm2 logs space-agent
```

**PM2 ecosystem file** (optional, `ecosystem.config.js`):

```javascript
module.exports = {
  apps: [{
    name: 'space-agent',
    cwd: '/opt/space-agent',
    script: './space',
    args: 'serve',
    instances: 1,
    autorestart: true,
    watch: false,
    max_memory_restart: '1G',
    env: {
      NODE_ENV: 'production',
      PORT: 3000
    },
    log_file: '/var/log/space-agent/combined.log',
    out_file: '/var/log/space-agent/out.log',
    error_file: '/var/log/space-agent/error.log',
    log_date_format: 'YYYY-MM-DD HH:mm:ss Z'
  }]
};
```

```bash
pm2 start ecosystem.config.js
pm2 save
```

---

## Part B: Install the Joomla Extension

### Step 10 — Download the Package

Download `pkg_spaceagent.zip` from the [GitHub Releases](https://github.com/piknar/joomla-space-agent/releases) page.

> The package contains:
> - `com_spaceagent.zip` — Component
> - `mod_spaceagent.zip` — Module
> - `plg_system_spaceagent.zip` — System Plugin

---

### Step 11 — Install in Joomla

1. Log in to your **Joomla Administrator** panel
2. Navigate to **System → Install → Extensions**
3. Click **Upload Package File**
4. Drag and drop `pkg_spaceagent.zip` or click **Browse** to select it
5. Click **Upload & Install**

Joomla will install all three extensions automatically and show a success message with links to the dashboard.

**Alternative — Install from URL or Directory:**
- **Install from URL**: Paste the direct ZIP download URL from GitHub Releases
- **Install from Folder**: Extract `pkg_spaceagent.zip` to a server folder and point Joomla to it

---

### Step 12 — Enable Module and Plugin

After installation, enable the module and plugin:

**Enable the Module:**
1. Go to **Extensions → Modules**
2. Find **Space Agent** in the list
3. Click the status icon (red circle → green check) to publish it
4. Optionally assign it to a module position (e.g., `sidebar-right`, `footer`) and menu items

**Enable the Plugin:**
1. Go to **Extensions → Plugins**
2. Search for **System - Space Agent**
3. Click the status icon to enable it (if not already enabled by the installer)

---

### Step 13 — Verify Database Tables

The package installer creates two database tables automatically. Verify they exist:

```sql
-- In your Joomla database (phpMyAdmin or MySQL CLI)
SHOW TABLES LIKE '%spaceagent%';
```

Expected tables:
- `#__spaceagent_instances` — Stores per-user agent instances
- `#__spaceagent_logs` — Audit and activity logs

If tables are missing, try reinstalling or run the SQL from:
- `administrator/components/com_spaceagent/sql/install.mysql.utf8.sql`

---

## Part C: Configure Joomla Space Agent

### Step 14 — Component Options

Navigate to **Components → Space Agent → Options** (gear icon).

**Required settings:**

| Field | Value | Example |
|-------|-------|---------|
| **Server URL** | Your Space Agent server HTTPS URL | `https://space-agent.example.com` |
| **SSO Secret** | The exact secret from `joomla_sso.js` | `b7f800aba213b3b21556e2d0eefe5faf...` |
| **Require Login** | Yes (recommended for production) | `Yes` |
| **Auto-Create** | Yes (auto-provision on registration) | `Yes` |

**Optional settings:**

| Field | Value | Default |
|-------|-------|---------|
| **Default Theme** | `dark`, `light`, or `canvas` | `dark` |
| **Embed Mode** | `iframe` (safer) or `direct` (advanced) | `iframe` |
| **iFrame Height** | CSS height value | `100vh` |
| **API Key** | Fallback secret if SSO secret is empty | *(empty)* |

Click **Save & Close**.

---

### Step 15 — Module Configuration

Navigate to **Extensions → Modules → Space Agent**:

1. **Title**: Set a display title (e.g., "AI Assistant")
2. **Position**: Choose a module position (e.g., `sidebar-right`, `footer`, `debug`)
3. **Status**: Published
4. **Menu Assignment**: Select pages where the module appears

**Module-specific parameters ("Options" tab):**

| Field | Value | Description |
|-------|-------|-------------|
| **Layout** | `default` (full) or `widget` (compact) | Visual layout |
| **Instance ID** | `0` (auto-detect) or specific ID | Force a specific instance |
| **Width** | `100%` | Module width CSS |
| **Height** | `400px` | Module height CSS |
| **Theme** | *(blank = use component default)* | Override theme |
| **Auto-Create** | `Yes` | Create instance if none exists |

Save the module.

---

### Step 16 — Plugin Configuration

Navigate to **Extensions → Plugins → System - Space Agent**:

| Field | Default | Description |
|-------|---------|-------------|
| **Inject Assets** | `Yes` | Inject iframe resize handler JavaScript |
| **Auto-Create Instance** | `Yes` | Create Space Agent instance on user registration |
| **Cleanup on Delete** | `Yes` | Remove instance when Joomla user is deleted |
| **Profile Tab** | `Yes` | Show Space Agent settings in user profile |

Save the plugin.

---

## Part D: Security & SSO Setup

### Step 17 — Generate SSO Secret

Generate a cryptographically strong secret (minimum 32 bytes / 256 bits):

```bash
# On your Space Agent server
openssl rand -hex 32

# Example output:
# b7f800aba213b3b21556e2d0eefe5fafc6e86dd2874f686c677a7d5963084a41
```

> **Never** reuse this secret for any other purpose. Treat it like a password.

---

### Step 18 — Synchronize Secrets

The **same secret** must exist in **two places**:

1. **Joomla component**: `Components → Space Agent → Options → SSO Secret`
2. **Space Agent server**: `joomla_sso.js` → `CONFIG.SSO_SECRET`

After changing either location, clear caches:

```bash
# On Space Agent server (if PM2)
pm2 restart space-agent

# In Joomla
System → Maintenance → Clear Cache
```

---

### Step 19 — Firewall & Access Control

Restrict access to your Space Agent server:

```bash
# UFW (Ubuntu)
sudo ufw default deny incoming
sudo ufw allow ssh
sudo ufw allow 'Nginx Full'   # Ports 80, 443
sudo ufw deny 3000            # Block direct access to Node.js port
sudo ufw enable

# Verify
sudo ufw status verbose
```

**Only Nginx (port 443) should be publicly accessible.** The Node.js server on port 3000 must only accept connections from `127.0.0.1` (localhost) via the Nginx reverse proxy.

---

## Part E: Testing & Verification

### Step 20 — Test SSO Authentication

1. Open your Joomla site in a browser
2. Log in as a registered user
3. Navigate to **Components → Space Agent**
4. The Space Agent interface should load inside the iframe
5. Check the browser's **Network** tab (F12 → Network):
   - Look for the `token=` parameter in the iframe URL
   - The Space Agent server should respond with `200 OK`
   - No CORS errors in the **Console** tab

---

### Step 21 — Test Auto-Provisioning

1. In Joomla admin, create a new test user: **Users → Manage → Add New User**
2. Fill in name, username, email, and password
3. Save the user
4. Log out of Joomla admin
5. Log in to the Joomla frontend as the new test user
6. Navigate to **Components → Space Agent**
7. A new agent instance should be created automatically
8. In Joomla admin, check **Components → Space Agent → Instances** — the new user should appear

---

### Step 22 — Test Module Widget

1. Ensure the **Space Agent module** is published and assigned to a visible position
2. Visit a Joomla frontend page where the module is assigned
3. The module should display the Space Agent interface (compact or full, depending on layout)
4. Log in as different users — each should see their own instance

---

## Troubleshooting

### Installation & Setup

| Symptom | Cause | Solution |
|---------|-------|----------|
| **Package install fails** | Joomla version < 5.0 or PHP < 8.1 | Upgrade Joomla/PHP; check `pkg_script.php` version checks |
| **Tables not created** | SQL error during install | Check MySQL version (5.7+); manually run SQL from `com_spaceagent/sql/` |
| **"No module file specified"** | Missing `mod_spaceagent.php` entry point | Verify the ZIP contains `mod_spaceagent.php` in the module root |

### SSO & Authentication

| Symptom | Cause | Solution |
|---------|-------|----------|
| **"Could not authenticate"** | SSO secret mismatch | Verify secrets match exactly in Joomla component and `joomla_sso.js` |
| **Token expired** | Clock skew between servers | Synchronize server time with `ntp`; check `TOKEN_MAX_AGE` |
| **CORS error in console** | Origin not allowed | Add Joomla domain to `ALLOWED_ORIGINS` in `joomla_sso.js` |

### Display & Embedding

| Symptom | Cause | Solution |
|---------|-------|----------|
| **Blank iframe / white screen** | Mixed content (HTTP iframe in HTTPS page) | Ensure Space Agent URL uses `https://` |
| **Refused to connect** | `X-Frame-Options` blocking | Set Nginx `X-Frame-Options` to `SAMEORIGIN` or configure CSP |
| **Module not showing** | Unpublished / wrong position | Publish module; assign to menu items; check permissions |

### Server & Performance

| Symptom | Cause | Solution |
|---------|-------|----------|
| **Server not reachable** | Firewall blocking | Open ports 80/443; block 3000 from external |
| **PM2 shows errored** | Node.js crash | Check logs: `pm2 logs space-agent`; verify config syntax |
| **High memory usage** | Memory leak or many users | Set `max_memory_restart: '1G'` in PM2 config; monitor with `pm2 monit` |

---

## Upgrading

To upgrade the Joomla extension:

1. Download the latest `pkg_spaceagent.zip` from [Releases](https://github.com/piknar/joomla-space-agent/releases)
2. In Joomla admin: **System → Install → Extensions → Upload Package File**
3. Install the new ZIP — Joomla's `method="upgrade"` in the manifest handles updates
4. Verify component, module, and plugin settings are preserved
5. Check the [CHANGELOG](CHANGELOG.md) for breaking changes

To upgrade the Space Agent server:

```bash
cd /opt/space-agent
git pull origin main
npm install
pm2 restart space-agent
```

---

## Uninstallation

1. In Joomla admin: **System → Manage → Extensions**
2. Search for **Space Agent**
3. Select the package `pkg_spaceagent`
4. Click **Uninstall**

This removes all three extensions and their database tables (if `cleanup_on_delete` is enabled in the plugin, user instance data may also be removed).

To clean the Space Agent server:

```bash
cd /opt/space-agent
pm2 delete space-agent
sudo rm -rf /opt/space-agent
sudo rm /etc/nginx/sites-available/space-agent
sudo rm /etc/nginx/sites-enabled/space-agent
sudo systemctl reload nginx
```

---

<p align="center">
  <sub>For additional help, open an issue at <a href="https://github.com/piknar/joomla-space-agent/issues">GitHub Issues</a> or visit <a href="https://ymmude.com">ymmude.com</a>.</sub>
</p>
