# Setup Guide: Joomla Space Agent Extension

## Prerequisites

- A running Joomla 5/6 site
- A server (VPS or dedicated) for the space-agent.ai Node.js backend
- Domain or subdomain pointing to the space-agent server
- MariaDB/MySQL access

## Step 1: Install space-agent.ai Server

On your backend server (e.g., `space-agent.example.com`):

```bash
# Clone the repository
git clone https://github.com/agent0ai/space-agent.git /opt/space-agent
cd /opt/space-agent

# Install dependencies
npm install

# Create configuration
cp server/config.js server/config.local.js
```

### Configure `server/config.js` or `config.local.js`:

```javascript
module.exports = {
  port: 3000,
  ssl: { key: '/path/to/privkey.pem', cert: '/path/to/fullchain.pem' },
  base: '/',
  log: { level: 'info' },
  // ... other space-agent config
};
```

## Step 2: Install Node.js Dependencies for SSO

```bash
cd /opt/space-agent
npm install bcryptjs mysql2
```

## Step 3: Install Joomla Package

1. Download `pkg_spaceagent.zip` from the GitHub releases.
2. In Joomla admin, go to **System → Install → Extensions**.
3. Drag and drop or browse to the ZIP file.
4. Joomla will install the component, module, and plugin.
5. Enable the module and plugin:
   - **Extensions → Modules**: Find `Space Agent` module and publish it
   - **Extensions → Plugins**: Find `System - Space Agent` and enable it

## Step 4: Configure Component Parameters

Go to **Components → Space Agent → Options**:

| Parameter | Description | Example |
|-----------|-------------|---------|
| `server_url` | URL of your space-agent.ai server | `https://space-agent.example.com` or `https://space-agent.ai` |
| `sso_secret` | Shared secret for HMAC token signing | `your-strong-random-secret` |
| `require_login` | Require Joomla login to access agent | `Yes` / `No` |
| `auto_create` | Auto-create instances on registration | `Yes` / `No` |

## Step 5: Deploy SSO Endpoint

Copy the `joomla_sso.js` file from the Joomla extension's API samples to your space-agent server:

```bash
# From your Joomla site, locate the API file (or download from repo)
cp /path/to/joomla_sso.js /opt/space-agent/server/api/joomla_sso.js

# Edit the SSO file to set the shared secret
nano /opt/space-agent/server/api/joomla_sso.js
```

Set the shared secret inside `joomla_sso.js` to match the one in your Joomla component parameters.

## Step 6: Deploy Login API

Copy the `joomla_login.js` file:

```bash
cp /path/to/joomla_login.js /opt/space-agent/server/api/joomla_login.js
```

This file handles user authentication and account provisioning.

## Step 7: Start the Space Agent Server

```bash
node /opt/space-agent/space serve
```

Consider using a process manager like PM2 for production:

```bash
npm install -g pm2
pm2 start /opt/space-agent/space -- serve
pm2 save
pm2 startup
```

## Step 8: Test the Integration

1. Open your Joomla site and navigate to **Components → Space Agent**
2. Log in as a test user
3. You should see the space-agent interface loaded via SSO
4. Check the module by adding it to a menu or module position

## Troubleshooting

### "Could not authenticate" error
- Verify the SSO secret matches between Joomla component and `joomla_sso.js`
- Check that the `server_url` in Joomla matches the actual space-agent URL
- Ensure the Joomla session is active

### Blank iframe
- Check browser console for CORS or mixed content errors
- Ensure the space-agent server is running and accessible
- Verify SSL certificates if using HTTPS

### User not created in space-agent
- Check that `auto_create` is set to `Yes` in component options
- Verify the `joomla_login.js` API is deployed and accessible
- Check space-agent server logs for errors

### Module not displaying
- Ensure the module is published and assigned to a valid menu item
- Check module permissions (e.g., Guest vs. Registered)

### Installation errors
- Verify Joomla version (5.x or 6.x required)
- Check PHP version (8.1+ required)
- Check database connection
- Look in Joomla's error log for SQL errors
