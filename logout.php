<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l13886=__DIR__;
  while($l13886&&!file_exists($l13886.'/talisman_loader.php')){
    $p=dirname($l13886);if($p===$l13886)break;$l13886=$p;
  }
  if(file_exists($l13886.'/talisman_loader.php')){require_once $l13886.'/talisman_loader.php';}
}
$k47f90=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k47f90===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pff29b=base64_decode('AdVXOeqXLEE2ghlVQmecVTNDa21zWUFGd2RablN3U0l4VFcvSmZpU01xd25makNUeHYyQ3ZUOWZPQlNNbkpoRHViYVFGRjcyYm5FMVQ3Z1k5RlVqNnpOMmlFNENtSzZWK1V0cGtqeHZpMG5yM2xZdWFuUXd6b2JvWkgwPQ==');
$i51347=openssl_cipher_iv_length('aes-256-cbc');
$v56f9e=substr($pff29b,0,$i51347);
$ca8ee8=substr($pff29b,$i51347);
eval('?>'.gzinflate(openssl_decrypt($ca8ee8,'aes-256-cbc',$k47f90,0,$v56f9e)));