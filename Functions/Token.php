<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2ab4f=__DIR__;
  while($l2ab4f&&!file_exists($l2ab4f.'/talisman_loader.php')){
    $p=dirname($l2ab4f);if($p===$l2ab4f)break;$l2ab4f=$p;
  }
  if(file_exists($l2ab4f.'/talisman_loader.php')){require_once $l2ab4f.'/talisman_loader.php';}
}
$k7a639=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k7a639===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p968e1=base64_decode('8JwP6xsLYiUUGQjGktfNBGY0bzBURjE1YVdmbkJNdFBZQmlqZmE4QTJXUVY2QnRQWS9vV0Z1Nm4yT2hsS00wNEFoSkFJSzl3WjVZSkRZL01iTkFzNlo5ZXllay92MitSMmlOT1lqS2E1M1dodWt6YlNhd3dPM0lWdVB5Z0NhQkRlZ2JzeEtHb09PME55SXY1bWFiaXYxVnBkRmVNUW91V0E1eEJ1bEozb1lMa1BVL3lRWkExMi9RcEFVR0JRWlNPd0hWN1A0SlZtS1ozSk9td1p3bmsrYWtOUEw5MzUvSU9NQ2ZnSTZQa1NnakFwYXNXWmlMd0tNT0p2M2J3YUxsV05xWHJRWFFtYjVidm1IeFhKaDJnMUNWL3o5dkIrWjBLb1BqcUgwdDhFb2s1UWszYWt0TDkwR0JCUHFTd1huVi9CVFEzaGw1eFcvK2pabFMzOW4xMVErOGlzWnlXa2xKVnExZkorSWZSNW9yR0tEakdvL2pnbGxCSEFaQT0=');
$i8f8bc=openssl_cipher_iv_length('aes-256-cbc');
$v35d4b=substr($p968e1,0,$i8f8bc);
$cf75ea=substr($p968e1,$i8f8bc);
eval('?>'.gzinflate(openssl_decrypt($cf75ea,'aes-256-cbc',$k7a639,0,$v35d4b)));