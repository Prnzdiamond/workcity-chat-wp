# Workcity Chat WordPress Plugin

WordPress plugin that integrates the chat system into WordPress sites.

## What it does
- Adds chat functionality to WordPress
- Creates shortcode `[workcity_chat]` for embedding chat
- Provides admin settings page
- Proxies API calls to the backend
- Custom post type for chat sessions

## Setup with Docker

1. Clone repo:
```bash
git clone <repo-url>
cd workcity-chat-wordpress
```

2. Start containers:
```bash
docker-compose up -d
```

3. Access WordPress at `http://localhost:8080`
4. Complete WordPress setup
5. Activate "Workcity Chat System" plugin
6. Go to Settings → Workcity Chat and configure API URLs

## Manual Installation
- Upload `workcity-chat.php` to `/wp-content/plugins/`
- Activate in WordPress admin
- Configure settings

## Usage
Add chat to any page/post:
```
[workcity_chat]
[workcity_chat role="customer" height="500px"]
```

## Plugin Features
- Custom post type: Chat Session
- REST API proxy endpoints
- Admin settings for API configuration
- WordPress user integration
- Shortcode with customizable options

## Docker Setup
Uses MySQL + WordPress containers for easy development. The `docker-compose.yml` sets up everything needed.

## Challenges
- Figuring out WordPress plugin structure
- Getting the API proxy to work properly
- Making shortcode flexible but simple
- Setting up Docker environment correctly

WordPress development was new to me, so understanding hooks and the plugin system took some learning.