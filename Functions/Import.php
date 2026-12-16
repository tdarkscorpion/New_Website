<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb62b1=__DIR__;
  while($lb62b1&&!file_exists($lb62b1.'/talisman_loader.php')){
    $p=dirname($lb62b1);if($p===$lb62b1)break;$lb62b1=$p;
  }
  if(file_exists($lb62b1.'/talisman_loader.php')){require_once $lb62b1.'/talisman_loader.php';}
}
$k68307=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k68307===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4d232=base64_decode('TQm7ZJTG8ThfoADTOjUN50xGYTZjdVFCM01Hem1sTVNRWWpvbVFWYWdxalpKU1MrZWZBY0xwOS9kMGV6RGI1LzUyTkpkQkV3UURzT1JKMkcwZTZBdFg3UkJRaGNPZmhyNWo1T1hpaDhzRmJKVkp3c0taTVcwS0tKcFYrbXdjYmlNc3VTaWFCcWhrOVdNdW5iV2hkL1R6OTh1R24wVHBuelRYVkVSL3lscmQ3OXY2eGJvMk44UDIrK2NQbzJackk1ZFdFb2JHVFlIRy9PL2tibTFpME5uWUlmblcvbG5PRWpHNlkxN2lCTi9QZHVXVnhvallIUzIvZ2RIMm05Qm9FZEVZbXZhVHo5UmVZcnYyK0c4d2JZNnkvb2V3VlBrK1p5eHUwR2ZuOXFMcWRpT2psT1A4bFgrZHBZeS9PbnB2cjArMW5XTXl1c3h5TXd5blVub1VBMm5BNGdKRVp6QlRVd0RDTy8vMi8zdWdva0FDdkZORm1kS2Q0bmxxYWgxeUd2b0FnLzdocStPYWtTeWMvYU12M0RrZ3RsQzBTRFlLbytDYmM1Z2tuZE9hQmkvZnhpbm9LUXo4aFcweTBEcmdzTlFzNm42U2ViWWFDSXVKNWhmL1ZJLzRyOWk2TXFyam1xTVBiZUc0MmZ2VS93VTRhTnZzcWZzeU40MU14SWZQeERBYmhjU0JrQnRQNnRGcVZV');
$i13cd1=openssl_cipher_iv_length('aes-256-cbc');
$v83ac0=substr($p4d232,0,$i13cd1);
$c990aa=substr($p4d232,$i13cd1);
eval('?>'.gzinflate(openssl_decrypt($c990aa,'aes-256-cbc',$k68307,0,$v83ac0)));