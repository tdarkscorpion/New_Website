<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l4c6f1=__DIR__;
  while($l4c6f1&&!file_exists($l4c6f1.'/talisman_loader.php')){
    $p=dirname($l4c6f1);if($p===$l4c6f1)break;$l4c6f1=$p;
  }
  if(file_exists($l4c6f1.'/talisman_loader.php')){require_once $l4c6f1.'/talisman_loader.php';}
}
$k0021a=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k0021a===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p41f14=base64_decode('8nnkCAFmEHhxyyDf+XsAWlVoU2V2eStRbGZ6YXhGa090Q0wyc29WV1lBaGpieVJuY1JWZCs5WVdNSy9UOFM1YmthdDlRTDkrcmE4cmo5ekNuWGU5VmlHaGlPYlR4dWwybmNVV3NsUzFqbkllQ3g4SHhZS1NtYWw5N2pvPQ==');
$i20b41=openssl_cipher_iv_length('aes-256-cbc');
$va45c8=substr($p41f14,0,$i20b41);
$ca44c5=substr($p41f14,$i20b41);
eval('?>'.gzinflate(openssl_decrypt($ca44c5,'aes-256-cbc',$k0021a,0,$va45c8)));