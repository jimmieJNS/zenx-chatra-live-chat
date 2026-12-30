# zenX Chatra Live Chat v1.0.8

Managed from Configuration > zenX Chatra Live Chat. Encapsulated plugin, no core file changes.

## Install

Copy `ZenxChatra` into `zc_plugins/` so the plugin lives at `zc_plugins/ZenxChatra/v1.0.7/`, then install **zenX Chatra Live Chat** from Admin > Plugins > Plugin Manager.

## Upgrading from v1.0.0 or earlier (plugin renamed in v1.0.1)

Copy the `ZenxChatra` folder into `zc_plugins/`, then install **zenX Chatra Live Chat** v1.0.1 from Admin > Plugins > Plugin Manager. Do not uninstall the old plugin first. The installer migrates the old registration, admin page and profile grants; configuration keys, settings and data are unchanged. Once v1.0.1 shows installed and enabled, delete the old plugin folder from `zc_plugins/`.
## Upgrading to v1.0.2

Copy the `ZenxChatra` folder into `zc_plugins/`, upgrade **zenX Chatra Live Chat** in Admin > Plugins > Plugin Manager, then delete the old version folder. Settings carry over; v1.0.2 adds side floating-tab positions and a tab/round style choice under Configuration > zenX Chatra Live Chat.

## Upgrading to v1.0.3

Copy the `ZenxChatra` folder into `zc_plugins/`, upgrade **zenX Chatra Live Chat** in Admin > Plugins > Plugin Manager, then delete the old version folder. Settings carry over. v1.0.3 adds custom button styles under Configuration > zenX Chatra Live Chat — custom pill, pill outline, vertical edge tab, round with text, and rounded square — plus a **Button text** setting used by those custom styles (blank = "Chat with us"). Custom buttons follow the Button position and Button color settings and show a red unread-count badge. Chatra's built-in Tab text is still set in the Chatra dashboard.

## Upgrading to v1.0.4

Copy the `ZenxChatra` folder into `zc_plugins/`, upgrade **zenX Chatra Live Chat** in Admin > Plugins > Plugin Manager, then delete the old version folder. Settings carry over. v1.0.4 changes **Button color** under Configuration > zenX Chatra Live Chat to a color picker synced with the hex value; tick **Use Chatra default color** for the previous blank/default behavior.

## Upgrading to v1.0.5

Copy the `ZenxChatra` folder into `zc_plugins/`, upgrade **zenX Chatra Live Chat** in Admin > Plugins > Plugin Manager, then delete the old version folder. Settings carry over. v1.0.5 adds a green online / red offline status dot on the custom button styles. Chatra's JS API does not expose whether an agent is signed in, so set **Online hours** and **Timezone** under Configuration > zenX Chatra Live Chat to the hours someone is watching Chatra (e.g. `Mon-Fri 07:30-16:00; Sat 08:00-15:00`, `America/New_York`); the dot is green inside those hours and red outside, re-checked every minute. Blank Online hours hides the dot. Built-in Tab/Round styles cannot carry the dot.

## Upgrading to v1.0.6

Copy the `ZenxChatra` folder into `zc_plugins/`, upgrade **zenX Chatra Live Chat** in Admin > Plugins > Plugin Manager, then delete the old version folder. Settings carry over unchanged.

## Upgrading to v1.0.7

Copy the `ZenxChatra` folder into `zc_plugins/`, upgrade **zenX Chatra Live Chat** in Admin > Plugins > Plugin Manager, then delete the old version folder. Settings carry over unchanged. v1.0.7 is an admin-page layout cleanup only: General / Button / Online Hours / Help tabs under Configuration > zenX Chatra Live Chat, with search, expand/collapse, a sticky Save button with an unsaved-changes warning, status badges, and dark/light support. No setting, data or chat behavior changes.

## v1.0.8 (2026-12-23)

Compatibility widened to Zen Cart 2.0.0-2.2.3 (PHP 8.0+). Installer configuration key writes/deletes now fall back to direct DB writes on 2.0.0. No settings or data changes; upgrade via Plugin Manager as usual and delete the old version folder afterwards.


## v1.0.9 (2026-12-30)

- Direct-access guards: opening a plugin PHP file by its web address now shows "Illegal Access" instead of a server error.
- Uninstall now removes the plugin's Configuration section once its settings are deleted (a shared section is kept while another plugin still uses it), so no empty section is left behind.
