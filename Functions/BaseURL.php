<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc7ae1=__DIR__;
  while($lc7ae1&&!file_exists($lc7ae1.'/talisman_loader.php')){
    $p=dirname($lc7ae1);if($p===$lc7ae1)break;$lc7ae1=$p;
  }
  if(file_exists($lc7ae1.'/talisman_loader.php')){require_once $lc7ae1.'/talisman_loader.php';}
}
$kecaca=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kecaca===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p37101=base64_decode('O6ibNwgFPJYw5A97SWbnW1RGT2lzZTloUllwMGpNZzRtMjU5ZjYwQ2llK0k4VlpORldzVGtWWGlmbHRYR0lnazNPNE9jNS9mS0hoSVpIUUNHUDZ0cHdvNjhYZmtUbE1iZkM2ODZOMzRXRkU0d3FyYUtSS3d1MFlWVmpNYk4zVm1FZVJZQWhsSjAwcFJNbmZyNkZ4NGtDdTBFLzA1ZHhWSWEvZFJyYWZIMDF3OS9qaVJyalJUOTlHTVl6Y1dieDI1eU94NXMrWkdOUHNDZXVPblE2Umt3NjByayttbjN4c1VtSjJMMGhnblJtY1BONHFGRTVUQWI2cVlka2lMaDNJazZHZ21xWGhnT2dNSHFyelkvNGo5Y1RuWnpFVHpDdVB2RFJaS290SkFFeHZkSFgwdEtpOEJTZzQrK2h2NS9NTy8rdDJ3dng5SElSN1F5NUVPTEF4K1ZqMlZPK0RweEIxV3Z5UkNiUUxnNGhrdTFPcHh2WnIxWEN4QTlVKzNTNXF0R0I5U1JJVmlyWUtQYjVicVhEb3hhYnZoTkQzZkxKVHE3eDZRYnJ1TU9aVzhmYTJjR1ZEZEs5TW51QXFrMnhreUZuOWl4VkY3SnptVFFpcEJLbkxnTkRpOWRJaHEwSTZFOGF1R0NVMGkwT3d1QjVVbUVSWks4ak1MM0UzaFg3N2JFYTBXY3RZdDlVY2tjazcxWkZWVzQ4Y0pvRXdMaXJSRkNtVEQwNUNKMS8rQVBxYjN5ajI5N0pJcE80ZXBrUFhyK1ExTE1Cdy9xd2VpSTgwaTZ3aVJGR1hOK1gvblBYdEdIcjZCeDdnSVpCT2hxUURDbC9VR21ueHBpWjBMUURTUEkzLzZ1OWw5ZUx6cXloMlo=');
$ibb297=openssl_cipher_iv_length('aes-256-cbc');
$ve3ffb=substr($p37101,0,$ibb297);
$ca43e6=substr($p37101,$ibb297);
eval('?>'.gzinflate(openssl_decrypt($ca43e6,'aes-256-cbc',$kecaca,0,$ve3ffb)));