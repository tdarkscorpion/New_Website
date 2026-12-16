<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l64f28=__DIR__;
  while($l64f28&&!file_exists($l64f28.'/talisman_loader.php')){
    $p=dirname($l64f28);if($p===$l64f28)break;$l64f28=$p;
  }
  if(file_exists($l64f28.'/talisman_loader.php')){require_once $l64f28.'/talisman_loader.php';}
}
$k680fe=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k680fe===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p7845a=base64_decode('NHlMsgNM2RBQp3SsmvRZqUpzSG0yZmpMWWhxR2x5UmExSHdaZWY4RkEyekZoenYvbmR5eDhLZWxLN1U5aEJpTkFGb2Z6V3pKRzJoNEdzamcrNkpMTllUMHNKc0RXT3M5UEVubWNsUFM5djhzVFV6eXYveEl3T1ppTWhqd2VPQUY3NnM4bHhBcDE5MVVLTjV5R3c0V3c2eDAyTGlaYUVjL3o4eDJydjdRb3F4L1JiWTdxL0d4VWlEWndHbDJIZ2hvNjk0QzhWNnkyZG1GQmxtS1hiYitDL2d6dkNSOXo5UUdXYUdWdlVkMkxGT3JpRFVBdDVFUXBsMENvUkgrc2FOQjZZREl1dzJ3cTgveWwyMHoyWktHVVRKbUlsK20xSjZsdUZXWUV5Wjd1Zkw0cXg2QU56VC80RUNOa1AwPQ==');
$i5820d=openssl_cipher_iv_length('aes-256-cbc');
$ve4db3=substr($p7845a,0,$i5820d);
$c5b209=substr($p7845a,$i5820d);
eval('?>'.gzinflate(openssl_decrypt($c5b209,'aes-256-cbc',$k680fe,0,$ve4db3)));