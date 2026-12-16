<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l28e53=__DIR__;
  while($l28e53&&!file_exists($l28e53.'/talisman_loader.php')){
    $p=dirname($l28e53);if($p===$l28e53)break;$l28e53=$p;
  }
  if(file_exists($l28e53.'/talisman_loader.php')){require_once $l28e53.'/talisman_loader.php';}
}
$k59e7f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k59e7f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p1731a=base64_decode('nRtdfasAQLphUk5cDL/u63BnVGlGMUNyK3BOcU1aTG80YkZoUUVlbGlCMCtSQWlON3BvYVBXNVh6U01TVlRZWmg1UFhQOFI1Q2c0aVRrd056RHVGNlZ4YmtzRmVMcWVseTI3SmxDRC9VRE9VaUVnSG5oNjh6ZEpqOGcrbVdwSjRGSkp1Ri9jV1hLWGZkZDVVaVdVczM3VHAwdmluUTVDTFB0TUhUd3ExVGY1NWQ5dDh1WUhQdE83ZWRZZGU0SmZmRGx5RHZDbzJCbkYzTlBzZThrU2QxWnF1L1Rua3NCQWJndlI4YzAyK2tIS290S25kbWdtVVhXc00yYnBneEpsTzRZeE1qanRiVWtvWXMyZkVFUXh5Y2NlNHo4K0VlNVZZdHJGb0ZtbXlJRkdOTlJPUmoySnJ0YkhTdW5zcGNOSjRIVU1EY1Q0Kzc1ZWJsNkRNUkFWeTZRa3NCTVYzNEJIU1llSW8xNEtzSTY3ZjRpNTZvZzZ2bnBzMkNoY0RBalpQRmZhUkNzTUttQ0Z2dUMyMWpwdWJsanAwL1E2cWhCaEtVdnZhL3BPcDZGb0JGQUFLRTNKZkpqSWcvMWZndTZjMkg4L3pGVTUrand4dUxjMm45bkt4YzNESUxLekFZZUFZZ3ZrVDdDWTVReVRjQ3ZTbzBYaUoxNzZ3Nld4VHJ6LzI0Q1J1OHFqdG44SmJuUFJBeWpLdTVKdHZJSHBQVTJwZGg4b3ltSHUrMWFtY0dCMTJOT1ZsejJTL2tGRzAwaVJ1cGh5RnBQK0h6KzlpaXRMSnRXMXA0Nyt2Y1lyQnRwL3htUytjMkg5KzRuVklxcXE2SHRBTE9rTzU1N2dXaGQ1d0RKMmFzVi9qbjRHakVXMzVDTElSc1R2SFVxdEkzdnpvRFFaN1dSTTlSZ25VbExFVVJLcE56NlROZUN5RlNVMHN1M3VXWGJGVHQvWXVibFlUUlFRejN4Qis1dWlOOU5FbU1RZDhya2kzbC9WcnpVYkh6b0NwbjExekNWMD0=');
$i8160c=openssl_cipher_iv_length('aes-256-cbc');
$v1103f=substr($p1731a,0,$i8160c);
$c40685=substr($p1731a,$i8160c);
eval('?>'.gzinflate(openssl_decrypt($c40685,'aes-256-cbc',$k59e7f,0,$v1103f)));