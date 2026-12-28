<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l02429=__DIR__;
  while($l02429&&!file_exists($l02429.'/talisman_loader.php')){
    $p=dirname($l02429);if($p===$l02429)break;$l02429=$p;
  }
  if(file_exists($l02429.'/talisman_loader.php')){require_once $l02429.'/talisman_loader.php';}
}
$k4fe78=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k4fe78===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2fe84=base64_decode('w2MSxvxhK2K/tx9vVFus/jl1RW83bjVxbEdWYVltbDExclB0SkovMnorUzBNbEtiWjNPbGJYcGh2ODZ2QmhweENLeTVZVVpwM0ttdGhzdlkvaTdRVjlZQ0JTLzFwbXcwbzcwNWZTNnBVTjZKODhub0xhVHRDdDBkMFRHWnVmOHg3TzJPSE9Ba0RLUmtMM0NXbnpnRmZkcnA2eGpQK1huRXFzTGlEOTRNT0hDQ0FYakhXeWMyUUY2TEpGcThra0pFQzVhcG44QlRGRWhOQkVnSW9nU29qS1lQVzlvSTJmdVRXb1kveEllN0JZVXd5SXlZSFZDd0NlMEUwQWt3V3RHc0Jzd3BGdkhac21HVW8xRzNJUG8wMExPRm5hVXFtb0tYL0x0Wjk3L0dLdnpPbjBscjRsWjExa1p5dUlBPQ==');
$i1378c=openssl_cipher_iv_length('aes-256-cbc');
$v75deb=substr($p2fe84,0,$i1378c);
$c52bfe=substr($p2fe84,$i1378c);
eval('?>'.gzinflate(openssl_decrypt($c52bfe,'aes-256-cbc',$k4fe78,0,$v75deb)));