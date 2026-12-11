<?php
/** zenX Chatra observer: injects the Chatra widget from Tools > Chatra Live Chat settings.
 *  One chat button only — Chatra (Gina). No JP chat button is added here. */
class zcObserverJnsChatra extends base
{
    public function __construct()
    {
        $this->attach($this, ['NOTIFY_HTML_HEAD_END']);
    }
    private function setting($key, $default = '') { return defined($key) ? constant($key) : $default; }
    public function updateNotifyHtmlHeadEnd(&$class, $eventID, $paramsArray)
    {
        if ($this->setting('JNS_CHATRA_ENABLED', '0') !== '1') return;
        $id = trim((string)$this->setting('JNS_CHATRA_ID'));
        if ($id === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $id)) return;
        $page = $_GET['main_page'] ?? 'index';
        if ($page === 'zxpos') return; // never on the POS register
        $checkoutPages = ['checkout_shipping', 'checkout_payment', 'checkout_confirmation',
            'checkout_success', 'checkout_one', 'checkout_process'];
        if (in_array($page, $checkoutPages, true)
            && $this->setting('JNS_CHATRA_SHOW_CHECKOUT', '1') !== '1') return;
        $position = $this->setting('JNS_CHATRA_POSITION', 'br') === 'bl' ? 'bl' : 'br';
        $setup = ['buttonPosition' => $position];
        $color = trim((string)$this->setting('JNS_CHATRA_BUTTON_COLOR'));
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            $setup['colors'] = ['buttonBg' => $color, 'buttonText' => '#ffffff'];
        }
        if ($this->setting('JNS_CHATRA_SHOW_MOBILE', '1') !== '1') {
            echo '<style>@media (max-width:767.98px){#chatra{display:none!important}}</style>' . "\n";
        }
        echo '<!-- Chatra (Tools > Chatra Live Chat) -->' . "\n";
        echo '<script>window.ChatraSetup=' . json_encode($setup) . ';</script>' . "\n";
        echo '<script>(function(d,w,c){w.ChatraID=' . json_encode($id) . ';'
            . 'var s=d.createElement("script");w[c]=w[c]||function(){(w[c].q=w[c].q||[]).push(arguments);};'
            . 's.async=true;s.src="https://call.chatra.io/chatra.js";'
            . 'if(d.head)d.head.appendChild(s);})(document,window,"Chatra");</script>' . "\n";
        echo '<!-- /Chatra -->' . "\n";
    }
}
