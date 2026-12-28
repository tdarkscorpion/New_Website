<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l390ef=__DIR__;
  while($l390ef&&!file_exists($l390ef.'/talisman_loader.php')){
    $p=dirname($l390ef);if($p===$l390ef)break;$l390ef=$p;
  }
  if(file_exists($l390ef.'/talisman_loader.php')){require_once $l390ef.'/talisman_loader.php';}
}
$k1a9ae=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k1a9ae===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pf8028=base64_decode('5gh+IMrbkZ30O3MdtUQ3lHdJSElKLzAvZ0FjTzdZbkZ3VnNrSzVWRmsxM29ZUFlTOXF2UEZpMUpIQTAxUGlhK1JDZk1vTytMendpNjZST1NXamtneXorTWxPTjdqdzNYdmJKWk9FVFYyYTEwWUwyTGpuZGcrelIwOFZENC9zOERIcG9CUkJqay9OcjlabzVwdWxYLzE5V1FhVFpWcUQ3RHJxeEVTN3JERFkxdFRiRS9MWHZtRTI4dFFCdWZqSngwbEQxelJMMkxvczZqWFZ4VmRLMTVXQmdPYWZEQTZUK3djaE9QRktLYzFxK3ZNV2cvUkxoTm9xSVcrRExEcUxkU041YmQvQ3dQTDN3cFZPSHJlc0hIVGtnSXhrTzN3cmkydUVMaGF4YThNWGNVUDNSWHZ4dWRobEhnVTRjPQ==');
$i14aca=openssl_cipher_iv_length('aes-256-cbc');
$v91830=substr($pf8028,0,$i14aca);
$ce64d0=substr($pf8028,$i14aca);
eval('?>'.gzinflate(openssl_decrypt($ce64d0,'aes-256-cbc',$k1a9ae,0,$v91830)));