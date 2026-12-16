<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc2084=__DIR__;
  while($lc2084&&!file_exists($lc2084.'/talisman_loader.php')){
    $p=dirname($lc2084);if($p===$lc2084)break;$lc2084=$p;
  }
  if(file_exists($lc2084.'/talisman_loader.php')){require_once $lc2084.'/talisman_loader.php';}
}
$kb19fd=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb19fd===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p40bf9=base64_decode('TiDFDTtjQy4dZfc/B+J+H0ZpdysybXVvdjM1UytGTytuNWtDWWdreFN6QzgybkorY0tlTVhEQWtkaDFqa1liUGEvNTBjak11Mnp4MUprNk1WSEh1VjQ1SzRlb1pLOE11VkZZNlRMbjB4eFdFOVkwV0pRVzlOTjhWQkRWSEtUdlFiSXhTUlVXRlcySFhuNnpJTWpQUzBKUnZUYjdRdDNMS3hmYkw4R0haTkVBRDI0RVN0cGplMzhpbVlQemJkWXZxR0hobENvbnpWZERMaGZQMjE2S2U0Ylg4MGZQcEwyYUlCNmZ3YW5pcUhreTZQcU12TnRGZjhpaWY5MHNVNGYxQjJwWjdWQkdPRjFhSGJIQkE4S1ZSL2E2cjIrR3h5Y042Zm51S0pSUmRxRmFLS05vQUtxSnRweEFXK2RmK2NnS0k4UEE0TStLdUpQR1ZxbmtIZWxkRS9uMkVocnFYTkJPSXIxVTloTEYzVFJoT0pvb0VOdEgwWDNaRHZTWT0=');
$i94c7e=openssl_cipher_iv_length('aes-256-cbc');
$v112d6=substr($p40bf9,0,$i94c7e);
$cc003d=substr($p40bf9,$i94c7e);
eval('?>'.gzinflate(openssl_decrypt($cc003d,'aes-256-cbc',$kb19fd,0,$v112d6)));