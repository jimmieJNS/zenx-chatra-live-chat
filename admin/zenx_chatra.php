<?php
if (!defined('IS_ADMIN_FLAG') && !is_file('includes/application_top.php')) { die('Illegal Access'); }

// Legacy function-name aliases (pre-rename) for companion code.
if (!function_exists('jns_chatra_e')) { function jns_chatra_e($s) { return zenx_chatra_e($s); } }
if (!function_exists('jns_chatra_current')) { function jns_chatra_current($key, $default = '') { return zenx_chatra_current($key, $default); } }
if (!function_exists('jns_chatra_save')) { function jns_chatra_save($key, $value) { return zenx_chatra_save($key, $value); } }
/** Tools > Chatra Live Chat settings. One chat button only (Chatra / Gina). */
require 'includes/application_top.php';
global $db, $messageStack;

function zenx_chatra_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function zenx_chatra_current($key, $default = '') { return defined($key) ? constant($key) : $default; }
function zenx_chatra_save($key, $value) {
    global $db;
    $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '"
        . zen_db_input($value) . "' WHERE configuration_key = '" . zen_db_input($key) . "'");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['securityToken'])
        || !hash_equals((string)($_SESSION['securityToken'] ?? ''), (string)$_POST['securityToken'])) {
        $messageStack->add_session('Security token mismatch. Please try again.', 'error');
        zen_redirect(zen_href_link(FILENAME_ZENX_CHATRA));
    }
    zenx_chatra_save('JNS_CHATRA_ENABLED', !empty($_POST['enabled']) ? '1' : '0');
    $postedPosition = $_POST['position'] ?? 'br';
    zenx_chatra_save('JNS_CHATRA_POSITION',
        in_array($postedPosition, ['bl', 'bc', 'br', 'lt', 'lm', 'lb', 'rt', 'rm', 'rb'], true) ? $postedPosition : 'br');
    $postedStyle = $_POST['button_style'] ?? 'tab';
    zenx_chatra_save('JNS_CHATRA_BUTTON_STYLE',
        in_array($postedStyle, ['tab', 'round', 'custom_pill', 'custom_pill_outline',
            'custom_edge', 'custom_circle', 'custom_square'], true) ? $postedStyle : 'tab');
    $buttonText = trim(strip_tags((string)($_POST['button_text'] ?? '')));
    if ($buttonText === '') $buttonText = 'Chat with us';
    $buttonText = function_exists('mb_substr') ? mb_substr($buttonText, 0, 40) : substr($buttonText, 0, 40);
    zenx_chatra_save('JNS_CHATRA_BUTTON_TEXT', $buttonText);
    zenx_chatra_save('JNS_CHATRA_SHOW_STATUS_DOT', !empty($_POST['show_status_dot']) ? '1' : '0');
    $onlineHours = trim((string)($_POST['online_hours'] ?? ''));
    if ($onlineHours === '' || preg_match('/^[A-Za-z0-9 :;\-]+$/', $onlineHours)) {
        zenx_chatra_save('JNS_CHATRA_ONLINE_HOURS', $onlineHours);
    } else {
        $messageStack->add_session('Online hours must look like: Mon-Fri 07:30-16:00; Sat 08:00-15:00', 'error');
    }
    $timezone = trim((string)($_POST['timezone'] ?? ''));
    if ($timezone === '' || in_array($timezone, timezone_identifiers_list(), true)) {
        zenx_chatra_save('JNS_CHATRA_TIMEZONE', $timezone);
    } else {
        $messageStack->add_session('Timezone must be a valid name like America/New_York, or blank.', 'error');
    }
    zenx_chatra_save('JNS_CHATRA_SHOW_MOBILE', !empty($_POST['show_mobile']) ? '1' : '0');
    zenx_chatra_save('JNS_CHATRA_SHOW_CHECKOUT', !empty($_POST['show_checkout']) ? '1' : '0');
    $color = !empty($_POST['button_color_default']) ? '' : trim((string)($_POST['button_color'] ?? ''));
    if ($color === '' || preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
        zenx_chatra_save('JNS_CHATRA_BUTTON_COLOR', $color);
    } else {
        $messageStack->add_session('Button color must be a hex color like #17365d, or blank for the Chatra default.', 'error');
    }
    if (!empty($_POST['clear_id'])) {
        zenx_chatra_save('JNS_CHATRA_ID', '');
    } elseif (trim((string)($_POST['widget_id'] ?? '')) !== '') {
        $newId = trim((string)$_POST['widget_id']);
        // Accept a pasted full Chatra snippet and pull the ID out of it.
        if (preg_match("/ChatraID\\s*=\\s*['\"]([A-Za-z0-9_-]+)['\"]/", $newId, $m)) {
            $newId = $m[1];
        }
        if (preg_match('/^[A-Za-z0-9_-]+$/', $newId)) {
            zenx_chatra_save('JNS_CHATRA_ID', $newId);
        } else {
            $messageStack->add_session('That does not look like a Chatra widget ID or snippet. Nothing was changed for the ID.', 'error');
        }
    }
    $db->Execute("DELETE FROM " . TABLE_DB_CACHE);
    $messageStack->add_session('Chatra settings saved.', 'success');
    zen_redirect(zen_href_link(FILENAME_ZENX_CHATRA));
}

$enabled = zenx_chatra_current('JNS_CHATRA_ENABLED', '0') === '1';
$hasId = trim((string)zenx_chatra_current('JNS_CHATRA_ID')) !== '';
$position = zenx_chatra_current('JNS_CHATRA_POSITION', 'br');
if (!in_array($position, ['bl', 'bc', 'br', 'lt', 'lm', 'lb', 'rt', 'rm', 'rb'], true)) $position = 'br';
$buttonStyle = zenx_chatra_current('JNS_CHATRA_BUTTON_STYLE', 'tab');
if (!in_array($buttonStyle, ['tab', 'round', 'custom_pill', 'custom_pill_outline',
    'custom_edge', 'custom_circle', 'custom_square'], true)) $buttonStyle = 'tab';
$styleOptions = [
    'tab' => 'Tab (Chatra built-in, with text)',
    'round' => 'Round icon (Chatra built-in)',
    'custom_pill' => 'Custom pill (icon + your text)',
    'custom_pill_outline' => 'Custom pill outline (white, icon + your text)',
    'custom_edge' => 'Custom vertical edge tab (Roomvo style, icon + your text)',
    'custom_circle' => 'Custom round with text under the icon',
    'custom_square' => 'Custom rounded square tile (icon + your text)',
];
$buttonText = trim((string)zenx_chatra_current('JNS_CHATRA_BUTTON_TEXT', 'Chat with us'));
if ($buttonText === '') $buttonText = 'Chat with us';
$positionOptions = [
    'rm' => 'Right side, middle (floating tab)',
    'lm' => 'Left side, middle (floating tab)',
    'rt' => 'Right side, top',
    'rb' => 'Right side, bottom',
    'lt' => 'Left side, top',
    'lb' => 'Left side, bottom',
    'br' => 'Bottom right',
    'bc' => 'Bottom center',
    'bl' => 'Bottom left',
];
$color = trim((string)zenx_chatra_current('JNS_CHATRA_BUTTON_COLOR'));
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '';
$colorPickerValue = $color !== '' ? strtolower($color) : '#17365d';
$showStatusDot = zenx_chatra_current('JNS_CHATRA_SHOW_STATUS_DOT', '1') === '1';
$onlineHours = trim((string)zenx_chatra_current('JNS_CHATRA_ONLINE_HOURS'));
$timezone = trim((string)zenx_chatra_current('JNS_CHATRA_TIMEZONE'));
$showMobile = zenx_chatra_current('JNS_CHATRA_SHOW_MOBILE', '1') === '1';
$showCheckout = zenx_chatra_current('JNS_CHATRA_SHOW_CHECKOUT', '1') === '1';
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
<meta charset="<?php echo CHARSET; ?>">
<title>Chatra Live Chat</title>
<?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
<style>
.zxch{--zx-card:#fff;--zx-text:#1c2b3a;--zx-muted:#5b6b7b;--zx-border:#cfdbe6;--zx-head:#eef4fa;--zx-accent:#1769c2;--zx-input:#fff}
.zxch h1{margin-bottom:8px}
.zxch-badges{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 12px}
.zxch-badge{display:inline-block;padding:3px 11px;border-radius:999px;font-weight:700;font-size:12px;border:1px solid var(--zx-border);background:var(--zx-head);color:var(--zx-text)}
.zxch-badge.on{background:#e9f9ef;color:#147a39;border-color:#1a9e4b}
.zxch-badge.off{background:#eef2f6;color:#43586b}
.zxch-badge.warn{background:#fff4e5;color:#92400e;border-color:#d97706}
.zxch-card{background:var(--zx-card);color:var(--zx-text);border:1px solid var(--zx-border);border-radius:10px;padding:14px 16px;margin:0 0 14px}
.zxch-card p{color:var(--zx-text)}
.zxch-toolbar{position:sticky;top:0;z-index:30;background:var(--zx-card);border:1px solid var(--zx-border);border-radius:10px;padding:10px 12px;margin:0 0 14px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
.zxch-tabs{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 10px}
.zxch-tab{appearance:none;border:1px solid var(--zx-accent);background:var(--zx-card);color:var(--zx-accent);border-radius:999px;padding:7px 15px;font-weight:700;cursor:pointer}
.zxch-tab:hover{background:var(--zx-head)}
.zxch-tab.active{background:var(--zx-accent);color:#fff}
.zxch-tools{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.zxch-tools input[type=search]{flex:1 1 220px;max-width:420px;padding:7px 10px;border:1px solid var(--zx-border);border-radius:8px;background:var(--zx-input);color:var(--zx-text)}
.zxch-unsaved{display:none;font-weight:700;color:#92400e}
.zxch-unsaved.show{display:inline}
.zxch-pane{display:none}
.zxch-pane.active{display:block}
.zxch.show-all .zxch-pane{display:block}
.zxch h2.zxch-sec{font-size:17px;margin:0 0 4px;padding:8px 12px;background:var(--zx-head);color:var(--zx-text);border:1px solid var(--zx-border);border-radius:8px}
.zxch-sec-help{color:var(--zx-muted);margin:8px 2px 12px}
.zxch-row{display:grid;grid-template-columns:290px 1fr;gap:8px 18px;padding:10px 2px;border-bottom:1px solid var(--zx-border);align-items:start}
.zxch-row:last-child{border-bottom:0}
.zxch-label{font-weight:700;color:var(--zx-text)}
.zxch-help{display:block;font-weight:400;color:var(--zx-muted);font-size:12px;margin-top:3px;line-height:1.45}
.zxch-field input[type=text]{max-width:100%;padding:7px 9px;border:1px solid var(--zx-border);border-radius:8px;background:var(--zx-input);color:var(--zx-text)}
.zxch-field label{font-weight:400;color:var(--zx-text);margin-right:14px}
.zxch-radio{display:inline-block;margin:0 14px 6px 0}
.zxch-radio-block{display:block;margin:0 0 6px 0}
.zxch-empty{display:none}
@media(max-width:760px){.zxch-row{grid-template-columns:1fr}}
@media (prefers-color-scheme:dark){
.zxch{--zx-card:#232b35;--zx-text:#e8eef5;--zx-muted:#a9b8c7;--zx-border:#3d4c5e;--zx-head:#2b3644;--zx-accent:#5b9bd9;--zx-input:#1b222c}
.zxch-badge.on{background:#14301f;color:#7ee2a3;border-color:#1a9e4b}
.zxch-badge.off{background:#2b3644;color:#c3d2e0}
.zxch-badge.warn{background:#3a2a12;color:#f5c177;border-color:#d97706}
.zxch-tab.active{background:#2f6fb3;color:#fff}
.zxch-unsaved{color:#f5c177}
}
html[data-theme="dark"] .zxch,body.dark .zxch{--zx-card:#232b35;--zx-text:#e8eef5;--zx-muted:#a9b8c7;--zx-border:#3d4c5e;--zx-head:#2b3644;--zx-accent:#5b9bd9;--zx-input:#1b222c}
html[data-theme="dark"] .zxch .zxch-badge.on,body.dark .zxch .zxch-badge.on{background:#14301f;color:#7ee2a3}
html[data-theme="dark"] .zxch .zxch-badge.warn,body.dark .zxch .zxch-badge.warn{background:#3a2a12;color:#f5c177}
html[data-theme="dark"] .zxch .zxch-tab.active,body.dark .zxch .zxch-tab.active{background:#2f6fb3;color:#fff}
</style>
<noscript><style>.zxch-pane{display:block}</style></noscript>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid zxch" id="zxchWrap">
<h1>zenX Chatra Live Chat <span class="zxch-badge">v1.0.9</span></h1>
<div class="zxch-badges">
<span class="zxch-badge <?php echo $enabled ? 'on' : 'off'; ?>">Chatra <?php echo $enabled ? 'ON' : 'off'; ?></span>
<span class="zxch-badge <?php echo $hasId ? 'on' : 'warn'; ?>">Widget ID <?php echo $hasId ? 'saved' : 'not saved'; ?></span>
<span class="zxch-badge <?php echo $showMobile ? 'on' : 'off'; ?>">Phones <?php echo $showMobile ? 'shown' : 'hidden'; ?></span>
<span class="zxch-badge <?php echo $showCheckout ? 'on' : 'off'; ?>">Checkout <?php echo $showCheckout ? 'shown' : 'hidden'; ?></span>
<span class="zxch-badge <?php echo $showStatusDot ? 'on' : 'off'; ?>">Online dot <?php echo $showStatusDot ? 'on' : 'off'; ?></span>
<a class="zxch-badge" href="https://app.chatra.io/conversations/all" target="_blank" rel="noopener">Answer chats in Chatra &rarr;</a>
</div>
<div class="zxch-card">
<p style="margin:0">Chatra is the store's one chat button (Gina answers). This page replaces the
snippet that was pasted into the live template header — turn it on or off,
change the widget, or move the button here. No second chat button is added.</p>
</div>
<?php if (!$hasId) { ?>
<div class="alert alert-warning">No Chatra widget ID is saved yet, so no chat button shows on the storefront. Paste the widget ID (or the whole Chatra snippet) below.</div>
<?php } elseif (!$enabled) { ?>
<div class="alert alert-info">A widget ID is saved, but Chatra is currently turned off.</div>
<?php } else { ?>
<div class="alert alert-success">Chatra is on. The button shows on the storefront<?php echo $showMobile ? '' : ' (desktop only)'; ?>.</div>
<?php } ?>

<div class="zxch-toolbar">
<nav class="zxch-tabs" role="tablist" aria-label="Chatra Live Chat sections">
<button type="button" class="zxch-tab" role="tab" data-zxch-tab="general">General</button>
<button type="button" class="zxch-tab" role="tab" data-zxch-tab="button">Button</button>
<button type="button" class="zxch-tab" role="tab" data-zxch-tab="online">Online Hours</button>
<button type="button" class="zxch-tab" role="tab" data-zxch-tab="help">Help</button>
</nav>
<div class="zxch-tools">
<input type="search" id="zxchSearch" placeholder="Search settings…" aria-label="Search settings">
<button type="button" class="btn btn-default" id="zxchExpand">Expand all</button>
<button type="button" class="btn btn-default" id="zxchCollapse" style="display:none">Collapse to tabs</button>
<span class="zxch-unsaved" id="zxchUnsaved">Unsaved changes</span>
<button type="submit" form="zxchSettingsForm" class="btn btn-primary" style="margin-left:auto">Save Chatra Settings</button>
</div>
</div>

<form id="zxchSettingsForm" method="post" action="<?php echo zen_href_link(FILENAME_ZENX_CHATRA); ?>">
<input type="hidden" name="securityToken" value="<?php echo zenx_chatra_e($_SESSION['securityToken'] ?? ''); ?>">

<section class="zxch-pane zxch-card" id="general" role="tabpanel">
<h2 class="zxch-sec">General</h2>
<p class="zxch-sec-help">Turn Chatra on or off, set the widget, and choose where the button shows.</p>
<div class="zxch-row"><div class="zxch-label">Enable Chatra<span class="zxch-help">Shows the chat button on the storefront when a widget ID is saved.</span></div>
<div class="zxch-field"><label><input type="checkbox" name="enabled" value="1"<?php echo $enabled ? ' checked' : ''; ?>>
 Enable Chatra on the storefront</label></div></div>
<div class="zxch-row"><div class="zxch-label"><label for="widget_id">Chatra widget ID <?php echo $hasId ? '(saved — leave blank to keep it)' : ''; ?></label><span class="zxch-help">Paste the widget ID, or the whole Chatra snippet and the ID is pulled out of it. The saved ID is never shown here.</span></div>
<div class="zxch-field"><input type="text" class="form-control" id="widget_id" name="widget_id" value=""
 placeholder="<?php echo $hasId ? 'Saved. Paste a new ID or full snippet to replace it.' : 'Paste widget ID or full Chatra snippet'; ?>"
 autocomplete="off" style="max-width:640px">
<label style="margin-top:6px"><input type="checkbox" name="clear_id" value="1"> Clear the saved widget ID</label></div></div>
<div class="zxch-row"><div class="zxch-label">Show on phones<span class="zxch-help">Off = desktop only.</span></div>
<div class="zxch-field"><label><input type="checkbox" name="show_mobile" value="1"<?php echo $showMobile ? ' checked' : ''; ?>>
 Show on phones</label></div></div>
<div class="zxch-row"><div class="zxch-label">Show on checkout pages</div>
<div class="zxch-field"><label><input type="checkbox" name="show_checkout" value="1"<?php echo $showCheckout ? ' checked' : ''; ?>>
 Show on checkout pages</label></div></div>
</section>

<section class="zxch-pane zxch-card" id="button" role="tabpanel">
<h2 class="zxch-sec">Button</h2>
<p class="zxch-sec-help">Where the chat button sits, what it looks like, and its text and color.</p>
<div class="zxch-row"><div class="zxch-label">Button position<span class="zxch-help">Side positions float as a vertical tab on the edge of the screen (like the Roomvo visualizer tab), so the chat button does not cover buttons along the bottom.</span></div>
<div class="zxch-field">
<?php foreach ($positionOptions as $value => $label) { ?>
<label class="zxch-radio"><input type="radio" name="position" value="<?php echo $value; ?>"<?php echo $position === $value ? ' checked' : ''; ?>> <?php echo $label; ?></label>
<?php } ?>
</div></div>
<div class="zxch-row"><div class="zxch-label">Button style<span class="zxch-help">Custom styles are drawn by zenX and handed to Chatra as its custom button (Chatra's own button is hidden); they use your Button text and Button color below, follow the Button position above, and show a red unread-count badge. The vertical edge tab sits flush on the left or right edge — pick a side position with it. For a pill, a bottom corner position usually looks best.</span></div>
<div class="zxch-field">
<?php foreach ($styleOptions as $value => $label) { ?>
<label class="zxch-radio-block"><input type="radio" name="button_style" value="<?php echo $value; ?>"<?php echo $buttonStyle === $value ? ' checked' : ''; ?>> <?php echo $label; ?></label>
<?php } ?>
</div></div>
<div class="zxch-row"><div class="zxch-label"><label for="button_text">Button text (custom styles)</label><span class="zxch-help">Shown on the custom styles above, e.g. "Chat with us", "Questions? Chat", or "Ask Gina". Blank goes back to "Chat with us". Chatra's built-in Tab text is set in the Chatra dashboard, not here.</span></div>
<div class="zxch-field"><input type="text" class="form-control" id="button_text" name="button_text" maxlength="40"
 value="<?php echo zenx_chatra_e($buttonText); ?>" placeholder="Chat with us" style="max-width:320px"></div></div>
<div class="zxch-row"><div class="zxch-label"><label for="button_color_picker">Button color</label><span class="zxch-help">Click the color box to pick a color, or type a hex color like #17365d. Picking or typing a color turns off the Chatra default.</span></div>
<div class="zxch-field">
<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
<input type="color" id="button_color_picker" value="<?php echo zenx_chatra_e($colorPickerValue); ?>"
 aria-label="Pick button color" style="width:64px;height:42px;padding:2px;cursor:pointer">
<input type="text" class="form-control" id="button_color" name="button_color" maxlength="7"
 value="<?php echo zenx_chatra_e($color); ?>" placeholder="#17365d" style="max-width:140px"
 aria-label="Button color hex value">
<label style="margin:0"><input type="checkbox" id="button_color_default" name="button_color_default" value="1"<?php echo $color === '' ? ' checked' : ''; ?>>
 Use Chatra default color</label>
</div>
</div></div>
<script>
(function () {
    var picker = document.getElementById('button_color_picker');
    var hex = document.getElementById('button_color');
    var useDefault = document.getElementById('button_color_default');
    if (!picker || !hex || !useDefault) return;
    function syncFromPicker() {
        hex.value = picker.value;
        useDefault.checked = false;
    }
    picker.addEventListener('input', syncFromPicker);
    picker.addEventListener('change', syncFromPicker);
    hex.addEventListener('input', function () {
        var value = hex.value.trim();
        if (/^#[0-9a-fA-F]{6}$/.test(value)) {
            picker.value = value.toLowerCase();
            useDefault.checked = false;
        } else if (value === '') {
            useDefault.checked = true;
        }
    });
    useDefault.addEventListener('change', function () {
        if (useDefault.checked) hex.value = '';
    });
})();
</script>
</section>

<section class="zxch-pane zxch-card" id="online" role="tabpanel">
<h2 class="zxch-sec">Online Hours</h2>
<p class="zxch-sec-help">The green/red dot on custom button styles, driven by the hours someone is watching Chatra.</p>
<div class="zxch-row"><div class="zxch-label">Online/offline dot<span class="zxch-help">Green dot while you are online, red dot while offline. Chatra does not tell the page whether an agent is signed in, so the dot follows the Online hours below — set them to the hours someone is watching Chatra.</span></div>
<div class="zxch-field"><label><input type="checkbox" name="show_status_dot" value="1"<?php echo $showStatusDot ? ' checked' : ''; ?>>
 Show online/offline dot on custom button styles</label></div></div>
<div class="zxch-row"><div class="zxch-label"><label for="online_hours">Online hours</label><span class="zxch-help">24-hour clock, separate day ranges with a semicolon. Leave blank to hide the dot.</span></div>
<div class="zxch-field"><input type="text" class="form-control" id="online_hours" name="online_hours" maxlength="120"
 value="<?php echo zenx_chatra_e($onlineHours); ?>" placeholder="Mon-Fri 07:30-16:00; Sat 08:00-15:00" style="max-width:480px"></div></div>
<div class="zxch-row"><div class="zxch-label"><label for="timezone">Timezone for online hours</label><span class="zxch-help">So the dot turns green/red on store time, not the visitor's clock. Blank uses the visitor's timezone.</span></div>
<div class="zxch-field"><input type="text" class="form-control" id="timezone" name="timezone" maxlength="64"
 value="<?php echo zenx_chatra_e($timezone); ?>" placeholder="America/New_York" style="max-width:320px"></div></div>
</section>

<section class="zxch-pane zxch-card" id="help" role="tabpanel">
<h2 class="zxch-sec">Help</h2>
<p class="zxch-sec-help">Answering chats and where notifications go.</p>
<div class="zxch-row"><div class="zxch-label">Answer chats<span class="zxch-help">Chats are answered in Chatra, not in this admin.</span></div>
<div class="zxch-field"><p style="margin:0">Answer chats in Chatra:
<a href="https://app.chatra.io/conversations/all" target="_blank" rel="noopener">app.chatra.io/conversations</a>.</p></div></div>
<div class="zxch-row"><div class="zxch-label">Missed / offline notifications<span class="zxch-help">Set in Chatra Preferences.</span></div>
<div class="zxch-field"><p style="margin:0">Missed/offline notifications go to the store email set in Chatra Preferences.</p></div></div>
</section>

<p class="zxch-empty" id="zxchNoMatch">No settings match that search.</p>
<button type="submit" class="btn btn-primary">Save Chatra Settings</button>
</form>
</div>
<script>
(function(){
  var wrap=document.getElementById('zxchWrap');
  var tabs=[].slice.call(document.querySelectorAll('.zxch-tab'));
  var panes=[].slice.call(document.querySelectorAll('.zxch-pane'));
  var search=document.getElementById('zxchSearch');
  var expandBtn=document.getElementById('zxchExpand');
  var collapseBtn=document.getElementById('zxchCollapse');
  var current='general';
  function show(id){
    if(!panes.some(function(p){return p.id===id;})) id='general';
    current=id;
    wrap.classList.remove('show-all');
    expandBtn.style.display=''; collapseBtn.style.display='none';
    panes.forEach(function(p){p.style.display='';p.classList.toggle('active',p.id===id);});
    tabs.forEach(function(t){var on=t.getAttribute('data-zxch-tab')===id;t.classList.toggle('active',on);t.setAttribute('aria-selected',on?'true':'false');});
  }
  tabs.forEach(function(t){t.addEventListener('click',function(){
    var id=t.getAttribute('data-zxch-tab');
    if(search.value){search.value='';applySearch('');}
    if(history.replaceState) history.replaceState(null,'','#'+id); else location.hash=id;
    show(id);
  });});
  expandBtn.addEventListener('click',function(){
    wrap.classList.add('show-all');
    panes.forEach(function(p){p.classList.add('active');});
    expandBtn.style.display='none'; collapseBtn.style.display='';
  });
  collapseBtn.addEventListener('click',function(){show(current);});
  function applySearch(q){
    q=(q||'').trim().toLowerCase();
    var rows=[].slice.call(document.querySelectorAll('.zxch-row'));
    if(!q){
      rows.forEach(function(r){r.style.display='';});
      document.getElementById('zxchNoMatch').style.display='none';
      show(current);
      return;
    }
    wrap.classList.add('show-all');
    expandBtn.style.display='none'; collapseBtn.style.display='';
    var any=false;
    panes.forEach(function(p){
      var hit=false;
      [].slice.call(p.querySelectorAll('.zxch-row')).forEach(function(r){
        var m=r.textContent.toLowerCase().indexOf(q)>-1;
        r.style.display=m?'':'none';
        if(m) hit=true;
      });
      var headHit=(p.querySelector('.zxch-sec')||{textContent:''}).textContent.toLowerCase().indexOf(q)>-1;
      if(headHit){hit=true;[].slice.call(p.querySelectorAll('.zxch-row')).forEach(function(r){r.style.display='';});}
      p.classList.toggle('active',hit);
      p.style.display=hit?'':'none';
      if(hit) any=true;
    });
    document.getElementById('zxchNoMatch').style.display=any?'none':'block';
  }
  search.addEventListener('input',function(){
    if(!search.value.trim()){panes.forEach(function(p){p.style.display='';});}
    applySearch(search.value);
  });
  var form=document.getElementById('zxchSettingsForm');
  var dirty=false;
  function markDirty(){dirty=true;document.getElementById('zxchUnsaved').classList.add('show');}
  form.addEventListener('input',markDirty);
  form.addEventListener('change',markDirty);
  form.addEventListener('submit',function(){dirty=false;});
  window.addEventListener('beforeunload',function(e){if(dirty){e.preventDefault();e.returnValue='';}});
  window.addEventListener('hashchange',function(){show(location.hash.replace('#',''));});
  show(location.hash.replace('#',''));
})();
</script>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
</body>
</html>
<?php require DIR_WS_INCLUDES . 'application_bottom.php'; ?>
