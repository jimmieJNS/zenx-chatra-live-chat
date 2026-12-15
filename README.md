# zenX Chatra Live Chat

Chatra live chat widget managed from **Tools > Chatra Live Chat** for Zen Cart 2.2.x: enable/disable, widget ID, button position and colour, and mobile/checkout visibility. Chatra is a third-party live-chat service — this plugin only manages its widget settings on your store; it is not Chatra itself and it is not affiliated with Chatra. You need your own Chatra account and widget ID; none is bundled.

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
