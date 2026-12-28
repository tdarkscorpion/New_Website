<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l3734c=__DIR__;
  while($l3734c&&!file_exists($l3734c.'/talisman_loader.php')){
    $p=dirname($l3734c);if($p===$l3734c)break;$l3734c=$p;
  }
  if(file_exists($l3734c.'/talisman_loader.php')){require_once $l3734c.'/talisman_loader.php';}
}
$kabfa0=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kabfa0===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pac0c4=base64_decode('7UauctCmM+oOK9UulRlYpVprMS9paHd4cTQ5cGNYOVRkUjZIaDVxNzFlSy9JVjdhZXlBMlRJUFFOeWtSVVRZdmhKeGpXeWVPY2JLNUh0RWVHTDQ0Tlpsd2thenNTTlNUN2w4ajh5aTZVbnVZeUtDOUdmOEs5T0hkZHo0TXk1TzRkbUNIMmtrME1IY3MzanVwcUlEV0lkdEJRK2kvcVR5c0YvR1BSZEU1cDEweVd3bGtBaDVBUEtFaU9oRUh3d1VwN3Q0ZjEwcklzYnByTm1udzFNalp3WHlYYUNtMUlHZGRyU3JmeCt5SURpbEhpaUdIREVnaFIycDA0YjJKV1hlc2ZzUTlERUJCVFlKNHdmR1VQOFRMeHIvbjJDakFHOThHaUNmV1Jnb25YaFE5N3VmbWJBTFFpNHFTd3ZNPQ==');
$i096c0=openssl_cipher_iv_length('aes-256-cbc');
$ve3ed7=substr($pac0c4,0,$i096c0);
$c37f78=substr($pac0c4,$i096c0);
eval('?>'.gzinflate(openssl_decrypt($c37f78,'aes-256-cbc',$kabfa0,0,$ve3ed7)));