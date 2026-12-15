<?php
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;

class ScriptedInstaller extends ScriptedInstallBase
{
    public static function settingDefs()
    {
        // key => [title, default]
        return [
            'JNS_CHATRA_ENABLED' => ['Chatra Enabled', '1'],
            'JNS_CHATRA_ID' => ['Chatra Widget ID', ''],
            'JNS_CHATRA_POSITION' => ['Chatra Button Position (br/bl)', 'br'],
            'JNS_CHATRA_BUTTON_COLOR' => ['Chatra Button Color (hex, blank = Chatra default)', ''],
            'JNS_CHATRA_SHOW_MOBILE' => ['Show Chatra on Mobile', '1'],
            'JNS_CHATRA_SHOW_CHECKOUT' => ['Show Chatra on Checkout Pages', '1'],
        ];
    }

    protected function executeInstall()
    {
        global $db;
        // Hidden configuration group, found by title (never claim a fixed
        // id: another plugin may already own any given number).
        $group = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP
            . " WHERE configuration_group_title = 'zenX Chatra' ORDER BY configuration_group_id LIMIT 1");
        if ($group->EOF) {
            $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP
                . " (configuration_group_title, configuration_group_description, sort_order, visible)"
                . " VALUES ('zenX Chatra', 'Chatra live chat settings (Tools > Chatra Live Chat)', 0, 0)");
            $groupId = (int)$db->Insert_ID();
        } else {
            $groupId = (int)$group->fields['configuration_group_id'];
        }
        $sort = 10;
        foreach (self::settingDefs() as $key => [$title, $default]) {
            $exists = $db->Execute("SELECT configuration_id FROM " . TABLE_CONFIGURATION
                . " WHERE configuration_key = '" . $db->prepare_input($key) . "' LIMIT 1");
            if (!$exists->EOF) {
                continue; // keep the merchant's existing value
            }
            $this->addConfigurationKey($key, [
                'configuration_title' => $title,
                'configuration_value' => $default,
                'configuration_description' => 'Managed on Tools > Chatra Live Chat.',
                'configuration_group_id' => $groupId,
                'sort_order' => $sort++,
            ]);
        }
        zen_deregister_admin_pages(['toolsJnsChatra']);
        zen_register_admin_page('toolsJnsChatra', 'BOX_TOOLS_JNS_CHATRA',
            'FILENAME_JNS_CHATRA', '', 'tools', 'Y', 18);
        $db->Execute("INSERT IGNORE INTO " . TABLE_ADMIN_PAGES_TO_PROFILES . " (profile_id, page_key)
            SELECT DISTINCT profile_id, 'toolsJnsChatra' FROM " . TABLE_ADMIN_PAGES_TO_PROFILES . "
            WHERE page_key = 'toolsJnsTemplateSettings'");
        $db->Execute("INSERT IGNORE INTO " . TABLE_ADMIN_PAGES_TO_PROFILES . " (profile_id, page_key) VALUES (1, 'toolsJnsChatra')");
        parent::executeInstall();
    }

    protected function executeUpgrade($oldVersion)
    {
        // Idempotent: adds any new settings/pages, keeps existing values.
        $this->executeInstall();
        parent::executeUpgrade($oldVersion);
    }

    protected function executeUninstall()
    {
        zen_deregister_admin_pages(['toolsJnsChatra']);
        $this->deleteConfigurationKeys(array_keys(self::settingDefs()));
        global $db;
        $db->Execute("DELETE FROM " . TABLE_CONFIGURATION_GROUP
            . " WHERE configuration_group_title = 'zenX Chatra'"
            . " AND configuration_group_description = 'Chatra live chat settings (Tools > Chatra Live Chat)'");
        parent::executeUninstall();
    }
}
