<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $le6124=__DIR__;
  while($le6124&&!file_exists($le6124.'/talisman_loader.php')){
    $p=dirname($le6124);if($p===$le6124)break;$le6124=$p;
  }
  if(file_exists($le6124.'/talisman_loader.php')){require_once $le6124.'/talisman_loader.php';}
}
$kb4cbb=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb4cbb===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p288ea=base64_decode('ZuZrfIjUn3LYiztNm+BpZUhzREtvSUJHRkEyTHFmK3F3ZGJQQ0trK3JTKzZzQUd5WU9QQ2l0c0RSbVFlbTlqZlFJK3k4RzdqQ0d5R3UvSXFvV3VScEdwL2xXOFBVQnFoUEx4VjExM3NlL3dKRTlyWUxxRkwvKzlPelYwUm0vYmt4T3NrUDFtL1dnMzRUQ0d6S2hMUVNHdER5NExhTjlNZ3ZXaFo1d1dtLzBwcmhIMUlmenhtc1AwM0ZkTVp4Q0VYUG5IQlNxS3pXMWZ6WHBEU3daeUpFYkU0alI0Q1VDeXVpSlFCeUlOcWFtYndCR1pGQ2ZaM0U4dDY5ejBFSmNmUzJJU3Ftb0UyS2M3aEpmYkRxRjladkg4SUU5LzFoc28yc0Urakp3ZWF5SGVDNjh0K3F2bXdHTXNkdlJ6WThZTzlDWFlTN1hEdm00elpDK3Ji');
$id0d37=openssl_cipher_iv_length('aes-256-cbc');
$va6e34=substr($p288ea,0,$id0d37);
$c0cac1=substr($p288ea,$id0d37);
eval('?>'.gzinflate(openssl_decrypt($c0cac1,'aes-256-cbc',$kb4cbb,0,$va6e34)));