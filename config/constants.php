<?php
// App Root
define('APPROOT', dirname(dirname(__FILE__)));

// VietQR configuration (fill these with your bank details)
// Bank BIN examples: Vietcombank 970436, Techcombank 970407, ACB 970416, MBBank 970422, VPBank 970432, BIDV 970418
// You can find BIN list on VietQR / NAPAS references.
define('VIETQR_BANK_BIN', '970407');      // e.g. '970436'
define('VIETQR_ACCOUNT_NO', '8888884569');    // e.g. '0123456789'
define('VIETQR_ACCOUNT_NAME', 'ShoeStore');  // e.g. 'NGUYEN VAN A'
define('VIETQR_TEMPLATE', 'compact2'); // common templates: compact2, compact, qr_only, print