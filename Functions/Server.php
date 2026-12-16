<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0d062=__DIR__;
  while($l0d062&&!file_exists($l0d062.'/talisman_loader.php')){
    $p=dirname($l0d062);if($p===$l0d062)break;$l0d062=$p;
  }
  if(file_exists($l0d062.'/talisman_loader.php')){require_once $l0d062.'/talisman_loader.php';}
}
$k7d69d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k7d69d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p5f198=base64_decode('dOhypeYuMNeWr+PiJ9uXB1EvY3RDVDdxc1IyUFVVemZCVkhQWHJCK1RFNG1kakk1NGcxMHErYk1wMElZUGNSVzQ1SnRZcGFKcW5TL0FhejB5M2w5bGNRdHlWRU01aWlvbmRrQnVkeUYxL3haNHBVTE1OYnNScVZWUjFaVVlneEw5T0hPQ3psb20wZWx1TkRCWm9tY09URzVlMisrZS96cXA5a04vcUpPdzM5MXd5eXB0MTBmZ2dEbEpJUDNuOHYxbVFuN0RmSExud0daSFNYM082OE13YXN2SlF5R0tMOFVPRFhCWDFMM0dZNTI1aXJsZ1Y1QjVyZDdEOG95SHJRSzRoNE9tdis1OUJuSjdybXllVHM1T0xTRll1d05Uc0o3VVlURXgvUHRsaVFBN0NjNnB4b2ZrNFVkSHM4PQ==');
$ibc34d=openssl_cipher_iv_length('aes-256-cbc');
$vd9fbe=substr($p5f198,0,$ibc34d);
$c98c64=substr($p5f198,$ibc34d);
eval('?>'.gzinflate(openssl_decrypt($c98c64,'aes-256-cbc',$k7d69d,0,$vd9fbe)));