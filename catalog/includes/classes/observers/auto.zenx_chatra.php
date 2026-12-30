<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
/** zenX Chatra observer: injects the Chatra widget from Tools > Chatra Live Chat settings.
 *  One chat button only — Chatra (Gina). No JP chat button is added here.
 *
 *  Button styles: Chatra's own 'tab' and 'round', plus zenX custom
 *  styles (custom_pill, custom_pill_outline, custom_edge,
 *  custom_circle, custom_square) rendered by this plugin and handed
 *  to Chatra via its documented customWidgetButton setting, which
 *  hides Chatra's default button. The custom button text comes from
 *  the Button text setting; an unread badge is driven by Chatra's
 *  onNewMessage callback.
 *
 *  Online/offline dot: Chatra's JS API exposes no agent-presence
 *  callback, so the dot is driven by the Online hours + Timezone
 *  settings (green inside those hours, red outside, re-checked
 *  every minute). If the Chatra widget element ever carries an
 *  online/offline marker in the page, that wins over the hours. */
class zcObserverZenxChatra extends base
{
    public function __construct()
    {
        $this->attach($this, ['NOTIFY_HTML_HEAD_END', 'NOTIFY_FOOTER_END']);
    }
    private function setting($key, $default = '') { return defined($key) ? constant($key) : $default; }

    public static function customStyles()
    {
        return ['custom_pill', 'custom_pill_outline', 'custom_edge', 'custom_circle', 'custom_square'];
    }

    /** Returns the resolved settings, or null when Chatra must not show. */
    private function resolve()
    {
        if ($this->setting('JNS_CHATRA_ENABLED', '0') !== '1') return null;
        $id = trim((string)$this->setting('JNS_CHATRA_ID'));
        if ($id === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $id)) return null;
        $page = $_GET['main_page'] ?? 'index';
        if ($page === 'zxpos') return null; // never on the POS register
        $checkoutPages = ['checkout_shipping', 'checkout_payment', 'checkout_confirmation',
            'checkout_success', 'checkout_one', 'checkout_process'];
        if (in_array($page, $checkoutPages, true)
            && $this->setting('JNS_CHATRA_SHOW_CHECKOUT', '1') !== '1') return null;
        $position = $this->setting('JNS_CHATRA_POSITION', 'br');
        if (!in_array($position, ['bl', 'bc', 'br', 'lt', 'lm', 'lb', 'rt', 'rm', 'rb'], true)) {
            $position = 'br';
        }
        $style = (string)$this->setting('JNS_CHATRA_BUTTON_STYLE', 'tab');
        if (!in_array($style, array_merge(['tab', 'round'], self::customStyles()), true)) {
            $style = 'tab';
        }
        $color = trim((string)$this->setting('JNS_CHATRA_BUTTON_COLOR'));
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '';
        $text = trim(strip_tags((string)$this->setting('JNS_CHATRA_BUTTON_TEXT', 'Chat with us')));
        if ($text === '') $text = 'Chat with us';
        $text = function_exists('mb_substr') ? mb_substr($text, 0, 40) : substr($text, 0, 40);
        return [
            'id' => $id, 'position' => $position, 'style' => $style,
            'isCustom' => in_array($style, self::customStyles(), true),
            'color' => $color, 'text' => $text,
            'showMobile' => $this->setting('JNS_CHATRA_SHOW_MOBILE', '1') === '1',
            'showStatusDot' => $this->setting('JNS_CHATRA_SHOW_STATUS_DOT', '1') === '1',
            'onlineHours' => trim((string)$this->setting('JNS_CHATRA_ONLINE_HOURS')),
            'timezone' => trim((string)$this->setting('JNS_CHATRA_TIMEZONE')),
        ];
    }

    public function updateNotifyHtmlHeadEnd(&$class, $eventID, $paramsArray)
    {
        $s = $this->resolve();
        if ($s === null) return;
        if ($s['isCustom']) {
            // Our own button (rendered in the footer) becomes the chat
            // button; Chatra hides its default button. buttonPosition
            // still tells Chatra which side the chat window opens on.
            $setup = ['customWidgetButton' => '.zenx-chatra-custom-button',
                      'buttonPosition' => $s['position']];
        } else {
            $setup = ['buttonPosition' => $s['position'], 'buttonStyle' => $s['style']];
        }
        if ($s['color'] !== '') {
            $setup['colors'] = ['buttonBg' => $s['color'], 'buttonText' => '#ffffff'];
        }
        if (!$s['showMobile']) {
            echo '<style>@media (max-width:767.98px){#chatra,.zenx-chatra-custom-button{display:none!important}}</style>' . "\n";
        }
        echo '<!-- Chatra (Tools > Chatra Live Chat) -->' . "\n";
        echo '<script>window.ChatraSetup=' . json_encode($setup) . ';';
        if ($s['isCustom']) {
            echo 'window.ChatraSetup.onNewMessage=function(){'
                . 'var b=document.querySelector(".zenx-chatra-badge");if(!b)return;'
                . 'var n=(parseInt(b.textContent,10)||0)+1;b.textContent=n;b.style.display="flex";};';
        }
        echo '</script>' . "\n";
        echo '<script>(function(d,w,c){w.ChatraID=' . json_encode($s['id']) . ';'
            . 'var s=d.createElement("script");w[c]=w[c]||function(){(w[c].q=w[c].q||[]).push(arguments);};'
            . 's.async=true;s.src="https://call.chatra.io/chatra.js";'
            . 'if(d.head)d.head.appendChild(s);})(document,window,"Chatra");</script>' . "\n";
        echo '<!-- /Chatra -->' . "\n";
    }

    public function updateNotifyFooterEnd(&$class, $eventID, $paramsArray)
    {
        $s = $this->resolve();
        if ($s === null || !$s['isCustom']) return;
        $bg = $s['color'] !== '' ? $s['color'] : '#17365d';
        $pos = $s['position'];
        $radius = '';
        if ($s['style'] === 'custom_edge') {
            $left = in_array($pos, ['lt', 'lm', 'lb', 'bl'], true);
            $place = $left ? 'left:0;' : 'right:0;';
            if (in_array($pos, ['lt', 'rt'], true)) $place .= 'top:18%;';
            elseif (in_array($pos, ['lb', 'rb'], true)) $place .= 'bottom:18%;';
            else $place .= 'top:50%;transform:translateY(-50%);';
            $radius = $left ? 'border-radius:0 10px 10px 0;' : 'border-radius:10px 0 0 10px;';
        } else {
            $map = [
                'bl' => 'left:18px;bottom:18px;',
                'bc' => 'left:50%;bottom:18px;transform:translateX(-50%);',
                'br' => 'right:18px;bottom:18px;',
                'lt' => 'left:18px;top:110px;',
                'lm' => 'left:18px;top:50%;transform:translateY(-50%);',
                'lb' => 'left:18px;bottom:110px;',
                'rt' => 'right:18px;top:110px;',
                'rm' => 'right:18px;top:50%;transform:translateY(-50%);',
                'rb' => 'right:18px;bottom:110px;',
            ];
            $place = $map[$pos];
        }
        $text = htmlspecialchars($s['text'], ENT_QUOTES, 'UTF-8');
        echo '<style>'
            . '.zenx-chatra-custom-button{position:fixed;z-index:9998;' . $place
            . 'display:inline-flex;align-items:center;justify-content:center;gap:8px;'
            . 'border:0;cursor:pointer;font:inherit;font-weight:600;font-size:15px;line-height:1.15;'
            . 'color:#fff;background:' . $bg . ';box-shadow:0 4px 16px rgba(0,0,0,.28);'
            . '-webkit-tap-highlight-color:transparent}'
            . '.zenx-chatra-custom-button svg{flex:0 0 auto}'
            . '.zenx-chatra-badge{position:absolute;top:-7px;right:-7px;min-width:20px;height:20px;'
            . 'padding:0 5px;border-radius:999px;background:#d92323;color:#fff;font-size:12px;'
            . 'font-weight:700;display:none;align-items:center;justify-content:center}'
            . '.zenx-chatra-status-dot{flex:0 0 auto;width:11px;height:11px;border-radius:50%;'
            . 'background:#d92323;border:2px solid #fff;box-shadow:0 0 0 1px rgba(0,0,0,.25)}'
            . '.zenx-chatra-status-dot.is-online{background:#1faa3c;'
            . 'box-shadow:0 0 0 1px rgba(0,0,0,.25),0 0 7px rgba(31,170,60,.9)}'
            . '.zenx-chatra-style-custom_pill{padding:13px 20px;border-radius:999px}'
            . '.zenx-chatra-style-custom_pill_outline{padding:12px 19px;border-radius:999px;'
            . 'background:#fff;color:' . $bg . ';border:2px solid ' . $bg . '}'
            . '.zenx-chatra-style-custom_edge{writing-mode:vertical-rl;padding:16px 10px;' . $radius . '}'
            . '.zenx-chatra-style-custom_circle{width:78px;height:78px;border-radius:50%;'
            . 'flex-direction:column;gap:2px;padding:8px;font-size:11px;text-align:center}'
            . '.zenx-chatra-style-custom_square{width:86px;min-height:74px;border-radius:16px;'
            . 'flex-direction:column;gap:3px;padding:10px 8px;font-size:12px;text-align:center}'
            . '</style>' . "\n";
        $showDot = $s['showStatusDot'] && $s['onlineHours'] !== '';
        echo '<button type="button" class="zenx-chatra-custom-button zenx-chatra-style-' . $s['style'] . '"'
            . ' aria-label="' . $text . '">'
            . ($showDot ? '<span class="zenx-chatra-status-dot" aria-hidden="true"></span>' : '')
            . '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">'
            . '<path d="M12 2C6.48 2 2 6.14 2 11.25c0 2.92 1.47 5.53 3.8 7.18-.16 1.13-.68 2.66-1.55 3.82 0 0 2.93-.34 5.03-1.62.85.24 1.76.37 2.72.37 5.52 0 10-4.14 10-9.25S17.52 2 12 2z"/>'
            . '</svg>'
            . '<span>' . $text . '</span>'
            . '<span class="zenx-chatra-badge" aria-hidden="true">0</span>'
            . '</button>' . "\n";
        $statusJs = '';
        if ($showDot) {
            $statusJs = 'var dot=b.querySelector(".zenx-chatra-status-dot");'
                . 'var hours=' . json_encode($s['onlineHours']) . ';'
                . 'var tz=' . json_encode($s['timezone']) . ';'
                . 'var baseLabel=' . json_encode($s['text']) . ';'
                . 'function mins(x){var p=x.split(":");return (+p[0])*60+(+p[1]||0);}'
                . 'function inHours(){try{var f=new Intl.DateTimeFormat("en-US",'
                . '{weekday:"short",hour:"2-digit",minute:"2-digit",hourCycle:"h23",'
                . 'timeZone:tz||undefined});var parts={};'
                . 'f.formatToParts(new Date()).forEach(function(p){parts[p.type]=p.value;});'
                . 'var days=["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];'
                . 'var today=days.indexOf(parts.weekday);'
                . 'var now=(+parts.hour%24)*60+(+parts.minute);'
                . 'var found=false;hours.split(";").forEach(function(chunk){'
                . 'var m=chunk.trim().match(/^([A-Za-z]{3})(?:\s*-\s*([A-Za-z]{3}))?\s+'
                . '(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})$/);if(!m)return;'
                . 'var a=days.indexOf(m[1]);var z=m[2]?days.indexOf(m[2]):a;if(a<0||z<0)return;'
                . 'var dayOk=a<=z?(today>=a&&today<=z):(today>=a||today<=z);'
                . 'if(dayOk&&now>=mins(m[3])&&now<mins(m[4]))found=true;});return found;'
                . '}catch(e){return false;}}'
                . 'function chatraMarker(){var c=document.getElementById("chatra");'
                . 'if(!c)return null;var s=((c.className||"")+" "+'
                . '(c.getAttribute("data-status")||"")).toLowerCase();'
                . 'if(s.indexOf("offline")>-1)return false;'
                . 'if(s.indexOf("online")>-1)return true;return null;}'
                . 'function paint(){if(!dot)return;var marker=chatraMarker();'
                . 'var online=marker===null?inHours():marker;'
                . 'dot.classList.toggle("is-online",online);'
                . 'b.title=online?"We are online — chat with us now"'
                . ':"We are offline — leave a message and we will reply";'
                . 'b.setAttribute("aria-label",baseLabel+(online?" (online)":" (offline)"));}'
                . 'paint();setTimeout(paint,2000);setTimeout(paint,5000);'
                . 'setTimeout(paint,10000);setInterval(paint,60000);';
        }
        echo '<script>(function(){var b=document.querySelector(".zenx-chatra-custom-button");'
            . 'if(!b)return;b.addEventListener("click",function(){'
            . 'var n=b.querySelector(".zenx-chatra-badge");'
            . 'if(n){n.textContent="0";n.style.display="none";}});'
            . $statusJs . '})();</script>' . "\n";
    }
}

// Legacy class-name alias so companion plugins/templates that
// still reference the pre-rename name keep working.
if (!class_exists('zcObserverJnsChatra', false)) {
    class_alias('zcObserverZenxChatra', 'zcObserverJnsChatra');
}
