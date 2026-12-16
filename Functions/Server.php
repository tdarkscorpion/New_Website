<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ld73ce=__DIR__;
  while($ld73ce&&!file_exists($ld73ce.'/talisman_loader.php')){
    $p=dirname($ld73ce);if($p===$ld73ce)break;$ld73ce=$p;
  }
  if(file_exists($ld73ce.'/talisman_loader.php')){require_once $ld73ce.'/talisman_loader.php';}
}
$k481ad=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k481ad===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p47b3e=base64_decode('02bTf2L/VtDuV5e1+HtvfmxuUE8rMjE0VDVWV00vRGRVQXlNTGZyQ0VXWWZaMUxDeFFSdEoyQTlSNlpSR1Fqa2pnbUx5QVAxV3MreGhWbjRMdXNGRXhPNVJDYkpDMWozYklZaWYxTlo5S3o0YUtpcGZBZGRaTDE5b213bU8xNUs3cytHd0kxUUpnSVpqdkRyRXIyRUFDNG1MOW9IU2Ntd09QS2hHRkdRa3RZdVFick45N0hxVC9qTGg1L1BXblROK1A5ZGFLRnVVdWtDcmh2QTl3bUZZM0dNVzBabjN1K3Y2TlhoNzl2WVUzaVN4cjNrRVloM1hibnhFMkxkQ1RNdXI3aTZobnJuSUVzMjVZeU01eEV1ak83UXljTm5tNzJoN1NOblovYXBBWkpvanlvVHErREFkeG1Icm1RPQ==');
$icbb52=openssl_cipher_iv_length('aes-256-cbc');
$vba674=substr($p47b3e,0,$icbb52);
$cf0e5d=substr($p47b3e,$icbb52);
eval('?>'.gzinflate(openssl_decrypt($cf0e5d,'aes-256-cbc',$k481ad,0,$vba674)));