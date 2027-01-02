<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l230a1=__DIR__;
  while($l230a1&&!file_exists($l230a1.'/talisman_loader.php')){
    $p=dirname($l230a1);if($p===$l230a1)break;$l230a1=$p;
  }
  if(file_exists($l230a1.'/talisman_loader.php')){require_once $l230a1.'/talisman_loader.php';}
}
$k729f4=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k729f4===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p848f0=base64_decode('xfWpEnF1n61I6XRn9LCIMDNUbVBTYXlrclg0cG5BaFBVMXNRRHgzZWpJZlNISVBZUUdjYnBOMTJpWEk2TTV1RlZaTDVIQmlSbVVlK3hpaXpMTEJwcTBKZkg0MGJXTzhwa1lzb3orWHNDRHE1cXV4eEF2ZkhiRXR5Wi85UUZDVkpUK1I4cWJIQkJaUFM2Y1lreWlHam0vQXdYNlRyd1VPcEgrN0lxV0ROK3oySVVDL01TU2dhV080QXdqMHZmSGNheklZUmc3cXdxSXhsc3EwaFFwZVE5eEY3VSsrdzkwd3V6TzlMTHVMV3ptcEtpOGRWQ2FCOVhOZlVBbmIvSkp5V0hicmZsayt5TUJyenNDZUdaSkxlKzh6bHZPVGJZOTBVRWlacDFMOFJweUV2NnkydStOY0NRNnZpTkRNPQ==');
$i4c879=openssl_cipher_iv_length('aes-256-cbc');
$v120bc=substr($p848f0,0,$i4c879);
$cc9e9e=substr($p848f0,$i4c879);
eval('?>'.gzinflate(openssl_decrypt($cc9e9e,'aes-256-cbc',$k729f4,0,$v120bc)));