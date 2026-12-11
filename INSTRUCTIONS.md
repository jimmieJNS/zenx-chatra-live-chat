# zenX Chatra Live Chat — Instructions

Version v1.0.0 · Requires Zen Cart 2.2.0, 2.2.1 or 2.2.2 · Author: zenX

## What it does

Manages the Chatra live-chat widget from **Tools > Chatra Live Chat**: enable/disable, widget ID, button position, and mobile and checkout visibility. Chatra is a third-party live-chat service — this plugin only manages its widget settings on your store; it is not Chatra itself and it is not affiliated with Chatra.

## Requirements

Zen Cart 2.2.x only, plus a Chatra account and widget ID from app.chatra.io. Without a widget ID the chat button does nothing.

## Install

1. In your Zen Cart admin, go to **Modules > Plugin Manager**.
2. If the plugin is already listed, skip to step 4. Otherwise, upload the
   plugin folder (`JnsChatra`) into your store's
   `zc_plugins/` directory, keeping the version folder inside it
   (`zc_plugins/JnsChatra/v1.0.0/`).
3. In **Modules > Plugin Manager**, find the plugin in the list and click
   **Install**. The installer creates the tables and settings it needs.
4. If your admin profile does not see the new menu item, go to
   **Admin > Admins > Admin Profiles**, edit your profile, and tick the
   new page.
5. Test on a copy of your store first if you can, and take a backup
   (files + database) before installing any plugin.

## Uninstall

Go to **Modules > Plugin Manager**, select the plugin and click
**Uninstall**. Uninstalling removes the plugin's files from the store
and its admin pages. Check the plugin's own notes below for anything
it stores in the database that uninstalling does or does not remove.

## Configure

Settings live on **Tools > Chatra Live Chat** (configuration keys start with `JNS_CHATRA_`):
- **Chatra Enabled** (default on).
- **Chatra Widget ID** — your widget ID from your Chatra account (blank by default; required).
- **Chatra Button Position** — `br` (bottom right) or `bl` (bottom left), default `br`.
- **Chatra Button Color** — hex colour, blank means Chatra's default.
- **Show Chatra on Mobile** (default on).
- **Show Chatra on Checkout Pages** (default on).

## How to use it

1. Create your widget in your Chatra account and copy the widget ID.
2. Paste it into **Tools > Chatra Live Chat** and save.
3. Check the storefront: the chat button appears in the position you chose. Answer chats in the Chatra app, not in Zen Cart.

Day to day: there is nothing to do in Zen Cart once it is set up, except turn it off from the same page if you stop using Chatra.

## Notes and conflicts

Your chats, agents and history live in Chatra. Removing this plugin only removes the widget from your store; it does not close your Chatra account.

---
*zenX plugin for Zen Cart. Install on a test copy of your store first, and keep a backup.*
