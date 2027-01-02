<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lac875=__DIR__;
  while($lac875&&!file_exists($lac875.'/talisman_loader.php')){
    $p=dirname($lac875);if($p===$lac875)break;$lac875=$p;
  }
  if(file_exists($lac875.'/talisman_loader.php')){require_once $lac875.'/talisman_loader.php';}
}
$kd4274=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kd4274===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pde995=base64_decode('t2ZVfiNKKfOChQr9GgAbAk10TnExRU5DWjBaZGs0NDdHTW04L0grTGZDR2JFOXBLbko3R0hRSisrNDhlY1JyMy9zU0dlTGpVY283a2U3UFgvSjdKRWJEZ0hTaTUrZ0g5RmU0ZjVqZXhRai9pRXNYdExkL1krV1ozZmloQmVZdVozc3hKK25TdmZ0R1I3UnI0dnRLbGVvTjRYZ2VNN2ZlMXJCZW9DTjdKZWVrNng1eFJ5V0ROSmp5NGlyVzlUNktEY2craHlqV09YRlFIOUtxODFUTmUxUkNDeDEwRXkreUtLRUFlUkErMUQ1cU4rbC9iV3hEL1lpT0htbGxXRE1QV2xRbG5jYVUwR2lIUWFHOHFQVU9TMWdWS0FoakQ4aGYyRnNzNThzZm1UU0ZuVE1lZmRodHFPeU9IM2pVPQ==');
$i96a65=openssl_cipher_iv_length('aes-256-cbc');
$vf7eae=substr($pde995,0,$i96a65);
$cec768=substr($pde995,$i96a65);
eval('?>'.gzinflate(openssl_decrypt($cec768,'aes-256-cbc',$kd4274,0,$vf7eae)));