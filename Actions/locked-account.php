<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb0f5b=__DIR__;
  while($lb0f5b&&!file_exists($lb0f5b.'/talisman_loader.php')){
    $p=dirname($lb0f5b);if($p===$lb0f5b)break;$lb0f5b=$p;
  }
  if(file_exists($lb0f5b.'/talisman_loader.php')){require_once $lb0f5b.'/talisman_loader.php';}
}
$k17adc=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k17adc===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2523d=base64_decode('bl//vHxn5kKnSmgAFMjCQnhTWmpnRWg1TGI4eFhxcFVMWXJ0RnoycU16Ym1ja3hRckNxQkdXbEVrVWJ2dTU1Y2o1amQ0bWdZVXJJYUhmM2wrZ3ZkY0xpamVBMG10SlF3V1IyT2VaVW51TTA1SUoxRFYyZWJYdFh2YnRyNGwybVBIazQzWXZpU1NWM0wvWTI4Q2FmWlNHZ0VGd0JWZzVkZUhBOVNtZjR5SXl4a0U3VDhHWE9objlFYU5LU3VzWmlVd0draFV6N1NFelgwNjJzc3R2cnkrWjRybnN2MFh5WVhvcEd4bGx4OHBtTWhHcldQSVEzOEx2ZEp6b1UrT0MyOHpUL3NxOGtMR2t1eUVqUjZLZmpEZFFZemxvR3RSdVJtS0FvcVpzbC9IK0FubElVeURZVkFVZFU0TklwdVFzbG4wSHhPaDlydDFQLzFCcUwrSnBJVHhuS1Fzb25EMkloV1I5Y2w1R0JvbnMrY0k0YnVpWlQweXlmNlEzR0hTWlBOcWlGYUFpV3l6T2Y2MnBLdWoxU3dHS2I1WlRzWk02VlpOZjgvZmUyMlRlWGpjVjRYNHlNNHNEWmMvQWhlOEUwWHhMTUQwTTgzdk1ZbWxUY214d245Qk1sSDVZZkh3WE9JUldaU25UL0tBbWlpUGxFeVdCblZXSjdqNWczUjFaZllHakxlaEZVcWk0WU5KZUxxM2ZDaG51WUcxU3lkSnlFUkpUejdYUG9uZStCN2c2Y29nUy9lK0xnQlJnakdaUUNCT1NUWmthUFN3QU9zb2oxN1JDbi9KRUxOSStxakNCZmVsRXpVeFhqTENhWDdCWG5FMkdhQ1pwS0RNRFBlaE5STk05RlFvZjN1Y1M3QzQyQUJkdnBjbHVJVncwcDNhZ2sycFNpRmx6bWw1Rm92TUhDcG1iUlY3UklWbnJpSDA1YU5ZUnlFc2hwYmZpcGFtVHBWbi95d2pSM1pnZm82bzBWaWZSenV2RXhrVThacFhNNmsvYXJsRG50TklvVT0=');
$i6f0ed=openssl_cipher_iv_length('aes-256-cbc');
$vf071b=substr($p2523d,0,$i6f0ed);
$ccb82d=substr($p2523d,$i6f0ed);
eval('?>'.gzinflate(openssl_decrypt($ccb82d,'aes-256-cbc',$k17adc,0,$vf071b)));