<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l10d38=__DIR__;
  while($l10d38&&!file_exists($l10d38.'/talisman_loader.php')){
    $p=dirname($l10d38);if($p===$l10d38)break;$l10d38=$p;
  }
  if(file_exists($l10d38.'/talisman_loader.php')){require_once $l10d38.'/talisman_loader.php';}
}
$k3caf5=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k3caf5===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pe0aad=base64_decode('i45fKl5cQEvKIiWCcDJVs01XdmFqakRKaDBMdzNEa2JjN2ZIdnZFRmw1TS96dXpUbTA1VGoxYWpvZ21NT05ta25DSGZXSnJQOFk5TTlaRFNMQVNWMWsrRU5mMTV0allYbTRMcDRPQnZLaXBOanZuait2c2d2NGVjTDVmc1BiYkM4eStiY3ZRVUxjcFdXTjMzZ0xyUTYzbyt6bmh6Rkd6WWRWSmdTS2ZTZlRwTVRDYjB3S3orcGQwTlkweTYxWTV6RGgvb042bEM2SGdkakRFdWZpUzFLN3VvdC8vZU1JSjZlajdOMUlBcDFQWkh5YTQ5bUVtMy9wMGE1U1FhZjFKdlNFSVdBUGdXM01aQU1SR3l2SHBLckt2VHpYQTl1RC9Ed1lwTE41U1hBVXBuaUNlcHZrWmxMUzRPNGJNQ05UVG1xK0oyVW9BLzRuSVZLTFZN');
$id7d6e=openssl_cipher_iv_length('aes-256-cbc');
$v4b4cd=substr($pe0aad,0,$id7d6e);
$cf2a1b=substr($pe0aad,$id7d6e);
eval('?>'.gzinflate(openssl_decrypt($cf2a1b,'aes-256-cbc',$k3caf5,0,$v4b4cd)));