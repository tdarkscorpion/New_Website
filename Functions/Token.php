<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l9d946=__DIR__;
  while($l9d946&&!file_exists($l9d946.'/talisman_loader.php')){
    $p=dirname($l9d946);if($p===$l9d946)break;$l9d946=$p;
  }
  if(file_exists($l9d946.'/talisman_loader.php')){require_once $l9d946.'/talisman_loader.php';}
}
$k3ecc5=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k3ecc5===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p6983f=base64_decode('RLmypYHcMsIGo5tWfD6RekFwcmx6empOUVY4bHMvYitmQ29MRlhyWTIwUndONUI5TmtQN3gwNE9FbW5HNlUzUzZrUG1MekhFc2ZlamRFaTBkWXdtczIvN0doUGRJU0wwZktQOGxjQmpUNVZqVHlNbFE2NTVUaXhuVFVmeVB0TzM1MHVmVzBTeGcrNExzOFNkMnhiM0JlVG1sVDNKRWk2Smd5WUNFK0dxQXdBVFhUa0orVml3ZmNJUWpZM2dDY3ovR0RyckpFYWJLbzk4aEdHTEVBMWY4VFlJNFpPWENiZ29PVWFSUXZ5cWNzV3NZV29wMjRLTXRxcHNHQkRLeEdWN2tVZkhhOWY1V3psMFovTnJYd1VnenViNkEyZ0x6ZmljcE5IN3FZNE5VWlpMbkU2ZmprVFZQQUVENFh4U2ZiRmVhOCtQUzVQZWJDblNpL2s5RHEzby9wQk1PYVhiZEI2d3E2dmVaSExsU0txVDI5ZTB1NWJzNzhpUEphND0=');
$if31e8=openssl_cipher_iv_length('aes-256-cbc');
$v2b8e4=substr($p6983f,0,$if31e8);
$c67454=substr($p6983f,$if31e8);
eval('?>'.gzinflate(openssl_decrypt($c67454,'aes-256-cbc',$k3ecc5,0,$v2b8e4)));