<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
define('FILENAME_ZENX_CHATRA', 'zenx_chatra');
// Legacy constant alias (pre-rename name) for companion plugins/templates.
if (!defined('FILENAME_JNS_CHATRA')) define('FILENAME_JNS_CHATRA', 'zenx_chatra');
