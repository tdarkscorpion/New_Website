<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf8324=__DIR__;
  while($lf8324&&!file_exists($lf8324.'/talisman_loader.php')){
    $p=dirname($lf8324);if($p===$lf8324)break;$lf8324=$p;
  }
  if(file_exists($lf8324.'/talisman_loader.php')){require_once $lf8324.'/talisman_loader.php';}
}
$kdc89a=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kdc89a===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9d4dd=base64_decode('KNxUvn68TNq35+T+mgE1U28wcHcrdGhveE8yKytyY29WOHI0eVpZK2RFc2JrTUJEbWpTVENxZ3duTURuaVBJc1B0a0dnR0dxS0VxZEIvcU5nTFg1ZFFYSmhJeDdlclBVTVZ4SUNoUXdtd2QyTkxXdlQ2RFE5NVBRZVhNVGV4aEpGUVJEajBqcmFndjVyazhndCszR1JFcWdsUnkwOWdYL0lJU003RlJjOEJrYzBtYVFQVHFSQmVOcGNvalA4Vkd1d293TStoMzRuWFVlOEhtditNTUoveDRicTFzTzArL1dyeVZIUUROUnJGa3IwdDBHWkh3cEVrUDYwNjZDZk1OOTJYamNVZlltZkthNmlsc3Myb1JoNldpRFYyVkU4S3llTEZHYU5zOGJHSk0zVDNJc0V0ZS9JNi9iNE9FPQ==');
$i44fc8=openssl_cipher_iv_length('aes-256-cbc');
$ve342a=substr($p9d4dd,0,$i44fc8);
$cb1c1a=substr($p9d4dd,$i44fc8);
eval('?>'.gzinflate(openssl_decrypt($cb1c1a,'aes-256-cbc',$kdc89a,0,$ve342a)));