<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
$define = [
    'BOX_TOOLS_ZENX_CHATRA' => 'zenX Chatra Live Chat',
];
$define['BOX_TOOLS_JNS_CHATRA'] = 'zenX Chatra Live Chat'; // legacy language-key alias
return $define;
