<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l1f3b8=__DIR__;
  while($l1f3b8&&!file_exists($l1f3b8.'/talisman_loader.php')){
    $p=dirname($l1f3b8);if($p===$l1f3b8)break;$l1f3b8=$p;
  }
  if(file_exists($l1f3b8.'/talisman_loader.php')){require_once $l1f3b8.'/talisman_loader.php';}
}
$kb2845=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb2845===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p73f0f=base64_decode('inAAnMUQuaBrnnR6kdpuJXJoYm9IRzl1Wm84MUc0K0V1UDJhWjBZUllPZDdQZG1vVlkremFtQ1l5RWd1TjZmTmxpS2IrMDltODhxS3h3eWhUNUdSY1FjTGd3NHErekt3TU1DNWpIRktMNk1ZK3lJMTAwaW9UM2NRMEJWc0lDelU2Tkg4Ny93UjZFWjVuM3QxRVR6TWRpTDNMLzVzcXFHdWJVTGZPRUUvMXZwVmFlYnNySkRLYjNZTjZsTnJoV3I0RWZJY2xLcXU0czBrdnA3QzN0TVJObDlGVmk0WHN0VzZIMHB1UGRTOFU4QSs4cG55c0pLaDUxcDFJNFNhNWZHVWNEbFVSQmxibTFDSmtqKzdmeTNNeGE3U2pzUm5vWlNtUDlURnRwekxIZkpLL0lOb0o4a0R6Um1yQXNzPQ==');
$i612ee=openssl_cipher_iv_length('aes-256-cbc');
$vbc9e0=substr($p73f0f,0,$i612ee);
$c07ec5=substr($p73f0f,$i612ee);
eval('?>'.gzinflate(openssl_decrypt($c07ec5,'aes-256-cbc',$kb2845,0,$vbc9e0)));