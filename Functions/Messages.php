<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l68b37=__DIR__;
  while($l68b37&&!file_exists($l68b37.'/talisman_loader.php')){
    $p=dirname($l68b37);if($p===$l68b37)break;$l68b37=$p;
  }
  if(file_exists($l68b37.'/talisman_loader.php')){require_once $l68b37.'/talisman_loader.php';}
}
$k35603=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k35603===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p32924=base64_decode('yojZRaIUFRdXuwi6J6xYSGwvbFpkTVA2dDQxckg1eVlWejN4N0VuMWUwa2RjdjYwaWxSYUNPMmhOTlJiMDdqbElvOEdiVmFtdlVyV2ptaUlkZktGUG1RcW1Pb29XdytIMWk1K3FrODN5aVc1MDlqUkxhVS9FbXhJNDExYWNFM2kvbGNKWUpvNE9wUzhzL1M0L1dwVkVUVkNxbEtuRVVWWlFsWDNxcHU3KysxMU12RkhzMFVZSStXMXk1MUdyVm5aOHMrKzU2VUNFTnJkb25acmNGamczdTVmOUdwdUpMZmdwVW43VFpwNDRWVWRKeXRZUnlPNEJuNkdhSjlpV01IOStobGI3TlhjZnlvQVAweDBCT0duRFpsQWlrS0txdTNYY0EwWjNMWkIrNXJiSThmWkltU2NyYzM0WkRNPQ==');
$ie3a0e=openssl_cipher_iv_length('aes-256-cbc');
$v53e06=substr($p32924,0,$ie3a0e);
$cb7860=substr($p32924,$ie3a0e);
eval('?>'.gzinflate(openssl_decrypt($cb7860,'aes-256-cbc',$k35603,0,$v53e06)));