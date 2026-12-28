<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l96da7=__DIR__;
  while($l96da7&&!file_exists($l96da7.'/talisman_loader.php')){
    $p=dirname($l96da7);if($p===$l96da7)break;$l96da7=$p;
  }
  if(file_exists($l96da7.'/talisman_loader.php')){require_once $l96da7.'/talisman_loader.php';}
}
$k9a94f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k9a94f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p487f4=base64_decode('esyTHNvJvoMi9n2KGFNOamRrS0tvMk9ZbGk4KzVJQW5PVUtWZGNrODJCdzE4dG5Uall3ekhqWHBjTlhzeXhmSG41eitsWndDeS9CdGFSTVpJdHpGSmJBQzdiVnVUK2dvd3ZhTTlXZ1Q5ZlE4WitBZytXajZtOFVKTmFtclVtRTgzZU5vQ1hYWURCai91Y1dCbG5kWjBLcVEwTTNwSVlodWNHVzhCSzZNcHB0R3FoYWE3aTVlUHVLQ2haR1ZtY3E5OEE1ZW9YV1I1NzRxczJPWVU3VU1DWktRKzZDQnFQOWRXRTdpOURuaHN0dGlTTktpQmREazFMenJLbldnanJ2RC9saExOVEwxVUNpWjB1ZFZubVNFNUVwU2hVYnh5Z1dOUHpWcnR6a0ZMdXAySHZDdzE1ZFVMcjFTWmZQemZVNmRzVjA4T281S05uVTZnZ21i');
$i87681=openssl_cipher_iv_length('aes-256-cbc');
$v448ff=substr($p487f4,0,$i87681);
$ca8695=substr($p487f4,$i87681);
eval('?>'.gzinflate(openssl_decrypt($ca8695,'aes-256-cbc',$k9a94f,0,$v448ff)));