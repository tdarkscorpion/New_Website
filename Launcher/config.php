<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc0aa2=__DIR__;
  while($lc0aa2&&!file_exists($lc0aa2.'/talisman_loader.php')){
    $p=dirname($lc0aa2);if($p===$lc0aa2)break;$lc0aa2=$p;
  }
  if(file_exists($lc0aa2.'/talisman_loader.php')){require_once $lc0aa2.'/talisman_loader.php';}
}
$k2adf5=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2adf5===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pf13d8=base64_decode('FigmGbvS3gurMh7vUORyaXJZMmtwWERQTTFvUytMdUpLWWh4cGZBeWNzbU1QbkRydjJvdGk5M2RBTkxPZ2JnYmFxc2hXVkkxTWM3UktYZG8wNTdiOHVQa29NcG90UWhGMFpJOUN5NHEzbTJ0Qmp1WGJZWWZBT1RqSU9pSGxvSXNvUjRLYml4R3B5SmNSWEhaYVoweW5SdTZOM0lYK3N5MEVhd2QyS1BlaGtjSi9kWTU5R3FhdlVIajhGR0orSHppdlRPc2pJQmErd3E2OEgycHQ5bTRUYzNyODgvcGRneGJjVjRRcGJmazRtc0pPK3dJbWU2aUhadGFzNHRkZVBRRExKQTlUbS8zT3JYYWI1UUNZbzZQTC95OVZoRWtGSE5iYVZrNktCYVRDMDZZYk9LVE10cEJpL1ZQUWdZPQ==');
$icb536=openssl_cipher_iv_length('aes-256-cbc');
$v7f66a=substr($pf13d8,0,$icb536);
$cc4d77=substr($pf13d8,$icb536);
eval('?>'.gzinflate(openssl_decrypt($cc4d77,'aes-256-cbc',$k2adf5,0,$v7f66a)));