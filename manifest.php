<?php
return [
    'pluginVersion' => 'v1.0.6',
    'pluginName' => 'zenX Chatra Live Chat',
    'pluginDescription' => 'Chatra live chat widget managed from Configuration > zenX Chatra Live Chat: enable/disable, widget ID, button position, button style (Chatra tab/round plus zenX custom pill, pill outline, vertical edge tab, round-with-text and rounded square styles with custom button text, color picker, unread badge and green online / red offline status dot driven by online-hours settings), mobile and checkout visibility. Chatra is a third-party live-chat service; this zenX plugin only manages its widget settings.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'zcVersions' => ['v2.2.0', 'v2.2.1', 'v2.2.2'],
    'changelog' => 'v1.0.6 2026-12-20: configuration group resolved by title instead of hard-coded id 901 (never hijacks another plugin group), Superuser profile grant added, menu wording corrected to Configuration; v1.0.5 2026-12-19: green online / red offline status dot on custom button styles, driven by new Online hours + Timezone settings in Configuration > zenX Chatra Live Chat (Chatra JS API exposes no agent-presence callback), re-checked every minute, with aria-label/title; v1.0.4 2026-12-19: Button color is now a color picker in Configuration > zenX Chatra Live Chat, synced with its hex value, with a Use Chatra default color option preserving the previous blank/default behavior; v1.0.3 2026-12-19: custom button styles in Configuration > zenX Chatra Live Chat (custom pill, pill outline, vertical edge tab, round with text, rounded square) via Chatra customWidgetButton, custom Button text setting, unread badge on custom buttons; v1.0.2 2026-12-19: all nine Chatra button positions (bottom bl/bc/br, left side lt/lm/lb, right side rt/rm/rb) and tab/round button style in Configuration > zenX Chatra Live Chat; side positions float as a vertical edge tab clear of bottom-of-page buttons; v1.0.1 2026-12-17: plugin folder and all internal names renamed to zenX (ZenxChatra folder, zenx_* admin page/files/classes/functions, zenx-* CSS/JS ids), with installer migration from the pre-rename registration, admin page, profile grants and stored setting helpers - configuration keys and zenx_ tables unchanged, delete the old plugin folder after installing; v1.0.0 initial release 2026-12-09',
    'github_repo' => '',
    'pluginGroups' => [],
];
