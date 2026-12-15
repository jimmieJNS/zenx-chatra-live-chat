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

## License

Licensed under the GNU General Public License v2.0 — see LICENSE.

---

## Install

1. Back up your store files and database, and test on a copy of your store
   first if you can.
2. Unzip the download and copy the plugin folder so the store contains
   `zc_plugins/JnsChatra/v1.0.0/manifest.php` (that is, upload the `JnsChatra`
   folder into `zc_plugins/`, keeping the `v1.0.0` version folder inside it).
   Do not rename the `JnsChatra` folder and do not copy the files loose into
   the store root. No core files are edited.
3. In Zen Cart admin go to **Modules > Plugin Manager**, find the plugin,
   and click **Install**.
4. Go to **Tools > Chatra Live Chat**, paste your own Chatra widget ID
   (blank by default — without it no chat button shows), and check the
   storefront. If you previously pasted a Chatra snippet into your
   template, remove it so only one chat button shows.

## Upgrade

Back up first. Replace `zc_plugins/JnsChatra/v1.0.0/` with the new
package contents (or add the newer version folder) and run the Plugin
Manager upgrade/install as prompted. Existing `JNS_CHATRA_*` settings
(including your widget ID) are kept; only missing settings/pages are
added.

## Uninstall

In **Modules > Plugin Manager**, uninstall **zenX Chatra Live Chat**.
That removes the **Tools > Chatra Live Chat** admin page, the
`JNS_CHATRA_*` configuration keys (widget ID included), and the plugin's
hidden configuration group, so the widget script is no longer injected.

## Data retained / purge (complete removal)

Retained on uninstall: nothing in your Zen Cart database. Your Chatra
account, agents, chats, and history live in Chatra and are **not**
deleted or closed by uninstalling this plugin.

To purge completely after uninstalling, delete the
`zc_plugins/JnsChatra/` folder. If any settings remain (for example after
a partial uninstall), run the SQL below, replacing `PREFIX_` with your
Zen Cart `DB_PREFIX` (often blank). To close the chat service itself,
do that in your Chatra account.

```sql
DELETE FROM PREFIX_configuration WHERE configuration_key LIKE 'JNS_CHATRA_%';
DELETE FROM PREFIX_configuration_group
 WHERE configuration_group_title = 'zenX Chatra';
DELETE FROM PREFIX_admin_pages_to_profiles WHERE page_key = 'toolsJnsChatra';
```

## External services

This plugin loads one external service, and only when it is enabled
**and** you have entered a widget ID: the shopper's browser loads the
Chatra widget script from `https://call.chatra.io/chatra.js`, after which
Chatra's own service handles the chat (your Chatra account's privacy
terms apply to chat data). The plugin itself sends nothing server-side
and bundles no widget ID. With the plugin disabled or the widget ID
blank, no external call is made. Chatra is a third-party service; this
plugin only manages its widget settings and is not affiliated with
Chatra.
