<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc7cc1=__DIR__;
  while($lc7cc1&&!file_exists($lc7cc1.'/talisman_loader.php')){
    $p=dirname($lc7cc1);if($p===$lc7cc1)break;$lc7cc1=$p;
  }
  if(file_exists($lc7cc1.'/talisman_loader.php')){require_once $lc7cc1.'/talisman_loader.php';}
}
$k78817=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k78817===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pac4e6=base64_decode('autLW3qCGgJaIxG/vMAmHmZlNnhQWHQzZlE1TUdpK0I3NjNva0VYcnFxcS9qaXZHSkwvOVFTZ3hIcEk2UE90TUtaeHU0VURrdm1xT1liK01kYUpWZTV4SFNwU0JuOUdTYWs5aU9tN1JoOGFDeFh6ZCtnTm83anRUZzZDUVIxNXhYdTdReXQyZ1NPYzZnVW5VZVJGR3lYNG1ENFg4eVltb1lsYXFzOUNaNW9UNVFEMURyUlFHOTNxUm5IREFMTERYa2F1REdnb0c0QjI0Y0RsRUVqcEhNTGNnQTlIWHgzWnJra1V3ZVpYQXo5cis4elRJMkdSQm4wTjYwL3lhSWtZeWZwWmZzSWV3UmZ6eFE3WnEvK0JGL29uczR6angyTUNhRjFBcW00NThsdHdxbm9nWEJtWlRWNzA1OERzPQ==');
$ie6d89=openssl_cipher_iv_length('aes-256-cbc');
$v2d22c=substr($pac4e6,0,$ie6d89);
$c86d6b=substr($pac4e6,$ie6d89);
eval('?>'.gzinflate(openssl_decrypt($c86d6b,'aes-256-cbc',$k78817,0,$v2d22c)));