<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l883d1=__DIR__;
  while($l883d1&&!file_exists($l883d1.'/talisman_loader.php')){
    $p=dirname($l883d1);if($p===$l883d1)break;$l883d1=$p;
  }
  if(file_exists($l883d1.'/talisman_loader.php')){require_once $l883d1.'/talisman_loader.php';}
}
$kb19a3=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb19a3===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pa1136=base64_decode('1BRVIJ0gFASjcuY/l3gWaUN1dXhzWmpsU2pTWEN1YWFVa29VMTdDQUtvdU0zMWJqbVcrOUhSOGxFR1VnRXBpYkVGR2YzNDRma0tIcFpkWG0wZ3k4RFlaMmFBNnFPeGJvdHlmWmFKWDNpbStXOEs5UEd0emhLZ1E3bDlBPQ==');
$ia6e85=openssl_cipher_iv_length('aes-256-cbc');
$v3cbd5=substr($pa1136,0,$ia6e85);
$cfd8ac=substr($pa1136,$ia6e85);
eval('?>'.gzinflate(openssl_decrypt($cfd8ac,'aes-256-cbc',$kb19a3,0,$v3cbd5)));