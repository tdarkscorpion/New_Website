<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lae7c6=__DIR__;
  while($lae7c6&&!file_exists($lae7c6.'/talisman_loader.php')){
    $p=dirname($lae7c6);if($p===$lae7c6)break;$lae7c6=$p;
  }
  if(file_exists($lae7c6.'/talisman_loader.php')){require_once $lae7c6.'/talisman_loader.php';}
}
$k9a890=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k9a890===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p75488=base64_decode('U76cpfjIWzwPLIB0ytWm90pyUlVzcnFTeTFpZmtqUTB3dmNSdGlXQnZWS0pUVGg5Nlh4VElaK3kwM0ltRlBWY2p1QmpwQ25hNXVFRWpVbDRiNE5vSE94L2I2Q1c2ZnhpZG5RRGZwYkR5eERQUHVEVGF3TVpEdFc5SCt3aWRGdVQ1VkxYQUsrQXZ4NThOTVVqQ0hMTFZtRE9pcDVJamhEZXR0eDlhMTlFWDM2RzJVOWRwb0kvdEkzRGFMeVVhU2VSb0VNVU5xejNlUTZSQlk2VytIQUdUd08wb01ZZXNvQlFWZkNsTEVkSklVVllHbVVIUXduWHdUaHk3N25VeXMrTVp0K0xKRVl0TGRmcmhQUWdIOVFGUjlkalhBVEllbmdhdU5GaDhKaFNMaktlTnpERU1SWnpsd2JFR2NVWkUvS0ZUWTJHc1RYT21La1dWYTZl');
$i79cb0=openssl_cipher_iv_length('aes-256-cbc');
$v5ee83=substr($p75488,0,$i79cb0);
$cec40f=substr($p75488,$i79cb0);
eval('?>'.gzinflate(openssl_decrypt($cec40f,'aes-256-cbc',$k9a890,0,$v5ee83)));