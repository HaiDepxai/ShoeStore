<?php
function view($view, $data = [])
{   
  $file = APPROOT . '\src\View' . '\\' . $view . '.php';
  // Check for view file

  if (is_readable($file))
  {
    
    if (isset($data['users'])) {
      $users = $data['users'];
    } else if (isset($data['user'])) {
      $user = $data['user'];
    } else {
      echo 'The key does not exist in the array.';
    }
    require_once $file;
  }
  else
  {
    // View does not exist
    die('<h1> 404 Page not found </h1>');
  }
}

if (!function_exists('getVietQrImageUrl')) {
  /**
   * Build VietQR image URL (no API key) using img.vietqr.io
   * Returns null if VietQR is not configured.
   */
  function getVietQrImageUrl($amount, $addInfo) {
    $bankBin = defined('VIETQR_BANK_BIN') ? (string)VIETQR_BANK_BIN : '';
    $accountNo = defined('VIETQR_ACCOUNT_NO') ? (string)VIETQR_ACCOUNT_NO : '';
    $accountName = defined('VIETQR_ACCOUNT_NAME') ? (string)VIETQR_ACCOUNT_NAME : '';
    $template = defined('VIETQR_TEMPLATE') ? (string)VIETQR_TEMPLATE : 'compact2';

    if ($bankBin === '' || $accountNo === '' || $accountName === '') {
      return null;
    }

    $amount = (int)$amount;
    $addInfo = trim((string)$addInfo);

    $base = "/image/{$bankBin}-{$accountNo}-{$template}.png";
    $query = http_build_query([
      'amount' => $amount > 0 ? $amount : null,
      'addInfo' => $addInfo !== '' ? $addInfo : null,
      'accountName' => $accountName,
    ]);

    return "https://img.vietqr.io{$base}?" . $query;
  }
}