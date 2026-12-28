<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l653fa=__DIR__;
  while($l653fa&&!file_exists($l653fa.'/talisman_loader.php')){
    $p=dirname($l653fa);if($p===$l653fa)break;$l653fa=$p;
  }
  if(file_exists($l653fa.'/talisman_loader.php')){require_once $l653fa.'/talisman_loader.php';}
}
$k04472=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k04472===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p88b17=base64_decode('s11UN9cUVra99o7FyUA9tGFmS3d3c2lPUE5TNnJqV0N3ZjROWkpnUExsS1E4NXlYQXEycW5vR3IzOTVWUGJEd3dKZTl5Qm9pUm0xMTYzelBWbDZKM09kSUJPWVlnbi9wTXZ4MWxzTE5GTktTTnAxSXVFSUJyQi9qL3lzPQ==');
$i46f2f=openssl_cipher_iv_length('aes-256-cbc');
$v85176=substr($p88b17,0,$i46f2f);
$cf0438=substr($p88b17,$i46f2f);
eval('?>'.gzinflate(openssl_decrypt($cf0438,'aes-256-cbc',$k04472,0,$v85176)));