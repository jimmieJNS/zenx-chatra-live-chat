<?php
/** Tools > Chatra Live Chat settings. */
require 'includes/application_top.php';
global $db, $messageStack;

function jns_chatra_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function jns_chatra_current($key, $default = '') { return defined($key) ? constant($key) : $default; }
function jns_chatra_save($key, $value) {
    global $db;
    $check = $db->Execute("SELECT configuration_id FROM " . TABLE_CONFIGURATION
        . " WHERE configuration_key = '" . zen_db_input($key) . "' LIMIT 1");
    if ($check->EOF) {
        $db->Execute("INSERT INTO " . TABLE_CONFIGURATION
            . " (configuration_title, configuration_key, configuration_value, configuration_description,"
            . " configuration_group_id, sort_order, date_added) VALUES ('" . zen_db_input($key) . "', '"
            . zen_db_input($key) . "', '" . zen_db_input($value)
            . "', 'Managed on Tools > Chatra Live Chat.', 0, 10, NOW())");
    } else {
        $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '"
            . zen_db_input($value) . "' WHERE configuration_key = '" . zen_db_input($key) . "'");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['securityToken'])
        || !hash_equals((string)($_SESSION['securityToken'] ?? ''), (string)$_POST['securityToken'])) {
        $messageStack->add_session('Security token mismatch. Please try again.', 'error');
        zen_redirect(zen_href_link(FILENAME_JNS_CHATRA));
    }
    jns_chatra_save('JNS_CHATRA_ENABLED', !empty($_POST['enabled']) ? '1' : '0');
    jns_chatra_save('JNS_CHATRA_POSITION', ($_POST['position'] ?? 'br') === 'bl' ? 'bl' : 'br');
    jns_chatra_save('JNS_CHATRA_SHOW_MOBILE', !empty($_POST['show_mobile']) ? '1' : '0');
    jns_chatra_save('JNS_CHATRA_SHOW_CHECKOUT', !empty($_POST['show_checkout']) ? '1' : '0');
    $color = trim((string)($_POST['button_color'] ?? ''));
    if ($color === '' || preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
        jns_chatra_save('JNS_CHATRA_BUTTON_COLOR', $color);
    } else {
        $messageStack->add_session('Button color must be a hex color like #17365d, or blank for the Chatra default.', 'error');
    }
    if (!empty($_POST['clear_id'])) {
        jns_chatra_save('JNS_CHATRA_ID', '');
    } elseif (trim((string)($_POST['widget_id'] ?? '')) !== '') {
        $newId = trim((string)$_POST['widget_id']);
        // Accept a pasted full Chatra snippet and pull the ID out of it.
        if (preg_match("/ChatraID\\s*=\\s*['\"]([A-Za-z0-9_-]+)['\"]/", $newId, $m)) {
            $newId = $m[1];
        }
        if (preg_match('/^[A-Za-z0-9_-]+$/', $newId)) {
            jns_chatra_save('JNS_CHATRA_ID', $newId);
        } else {
            $messageStack->add_session('That does not look like a Chatra widget ID or snippet. Nothing was changed for the ID.', 'error');
        }
    }
    $db->Execute("DELETE FROM " . TABLE_DB_CACHE);
    $messageStack->add_session('Chatra settings saved.', 'success');
    zen_redirect(zen_href_link(FILENAME_JNS_CHATRA));
}

$enabled = jns_chatra_current('JNS_CHATRA_ENABLED', '0') === '1';
$hasId = trim((string)jns_chatra_current('JNS_CHATRA_ID')) !== '';
$position = jns_chatra_current('JNS_CHATRA_POSITION', 'br') === 'bl' ? 'bl' : 'br';
$color = jns_chatra_current('JNS_CHATRA_BUTTON_COLOR');
$showMobile = jns_chatra_current('JNS_CHATRA_SHOW_MOBILE', '1') === '1';
$showCheckout = jns_chatra_current('JNS_CHATRA_SHOW_CHECKOUT', '1') === '1';
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
<meta charset="<?php echo CHARSET; ?>">
<title>Chatra Live Chat</title>
<?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid">
<h1>Chatra Live Chat</h1>
<p>Manage the Chatra live-chat widget here — turn it on or off, change the
widget, or move the button. No template edit is needed; if you previously
pasted a Chatra snippet into your template, remove it so only one chat
button shows. Chats are answered in your Chatra account, not in Zen Cart.</p>
<?php if (!$hasId) { ?>
<div class="alert alert-warning">No Chatra widget ID is saved yet, so no chat button shows on the storefront. Paste the widget ID (or the whole Chatra snippet) below.</div>
<?php } elseif (!$enabled) { ?>
<div class="alert alert-info">A widget ID is saved, but Chatra is currently turned off.</div>
<?php } else { ?>
<div class="alert alert-success">Chatra is on. The button shows on the storefront<?php echo $showMobile ? '' : ' (desktop only)'; ?>.</div>
<?php } ?>
<form method="post" action="<?php echo zen_href_link(FILENAME_JNS_CHATRA); ?>">
<input type="hidden" name="securityToken" value="<?php echo jns_chatra_e($_SESSION['securityToken'] ?? ''); ?>">
<div class="form-group">
<label><input type="checkbox" name="enabled" value="1"<?php echo $enabled ? ' checked' : ''; ?>>
 Enable Chatra on the storefront</label>
</div>
<div class="form-group">
<label for="widget_id">Chatra widget ID <?php echo $hasId ? '(saved — leave blank to keep it)' : ''; ?></label>
<input type="text" class="form-control" id="widget_id" name="widget_id" value=""
 placeholder="<?php echo $hasId ? 'Saved. Paste a new ID or full snippet to replace it.' : 'Paste widget ID or full Chatra snippet'; ?>"
 autocomplete="off" style="max-width:640px">
<label style="margin-top:6px"><input type="checkbox" name="clear_id" value="1"> Clear the saved widget ID</label>
</div>
<div class="form-group">
<label>Button position</label><br>
<label><input type="radio" name="position" value="br"<?php echo $position === 'br' ? ' checked' : ''; ?>> Bottom right</label>
&nbsp;&nbsp;
<label><input type="radio" name="position" value="bl"<?php echo $position === 'bl' ? ' checked' : ''; ?>> Bottom left</label>
</div>
<div class="form-group">
<label for="button_color">Button color (blank = Chatra default)</label>
<input type="text" class="form-control" id="button_color" name="button_color"
 value="<?php echo jns_chatra_e($color); ?>" placeholder="#17365d" style="max-width:200px">
</div>
<div class="form-group">
<label><input type="checkbox" name="show_mobile" value="1"<?php echo $showMobile ? ' checked' : ''; ?>>
 Show on phones</label><br>
<label><input type="checkbox" name="show_checkout" value="1"<?php echo $showCheckout ? ' checked' : ''; ?>>
 Show on checkout pages</label>
</div>
<button type="submit" class="btn btn-primary">Save Chatra Settings</button>
</form>
<p style="margin-top:16px">Answer chats in Chatra:
<a href="https://app.chatra.io/conversations/all" target="_blank" rel="noopener">app.chatra.io/conversations</a>.
Missed/offline notifications go to the store email set in Chatra Preferences.</p>
</div>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
</body>
</html>
<?php require DIR_WS_INCLUDES . 'application_bottom.php'; ?>
