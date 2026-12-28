<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l72559=__DIR__;
  while($l72559&&!file_exists($l72559.'/talisman_loader.php')){
    $p=dirname($l72559);if($p===$l72559)break;$l72559=$p;
  }
  if(file_exists($l72559.'/talisman_loader.php')){require_once $l72559.'/talisman_loader.php';}
}
$k5349c=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k5349c===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd0e6c=base64_decode('vHTPQxc9dEwmUvMeu3nuLENJRk9SeFNHQ0svdzkvKzh0YVlLdVRhN1JqYWNxOGl0YTNBZi9jRWxSejloRjFjMzJhcTZHZDl0NVh6Tk56NkwwREZVNzFaNldYMEhKTWRUQytpaWQwNzd5TC8vMG1XYllDTkx1Umt3QjZRPQ==');
$ic46a7=openssl_cipher_iv_length('aes-256-cbc');
$v2d26b=substr($pd0e6c,0,$ic46a7);
$c5d292=substr($pd0e6c,$ic46a7);
eval('?>'.gzinflate(openssl_decrypt($c5d292,'aes-256-cbc',$k5349c,0,$v2d26b)));