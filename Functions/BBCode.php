<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l48a87=__DIR__;
  while($l48a87&&!file_exists($l48a87.'/talisman_loader.php')){
    $p=dirname($l48a87);if($p===$l48a87)break;$l48a87=$p;
  }
  if(file_exists($l48a87.'/talisman_loader.php')){require_once $l48a87.'/talisman_loader.php';}
}
$k4e419=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k4e419===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4e6c3=base64_decode('FG0GQ0gywH0aWtzPGyBJGFZXNUNaaEU1ZVNTOExjQ0l1YzdBSVFkUVhGZ2dURi9uNmYwVlpIZTRTR28zQmx2OTVtL24veURTMUJVTzdwNGRya2Z3c0VnQnM4UDZsOXVMYVErMXFYcUxlSjd3akhER0FnR3BEb25uZDFmS013MHlSV29SZVh4YUpkWFh3SlF3ZVJkRksvRGtDZkliaTlXWVQ5NVQ0bjZvellMd1BSelZjQ0h3OHoxeVh1U1lKQ1Z4a20yZXh1bmw2Skc3T0lDaTQyUm5wSnlBNWlaSTlUd3VSTlhwZDlnSDBuWTk0TTYweDBUZWNjR2dGbDI5bjdGTXZmK0RoWXBmTVJ4di95WW8zY08zNUtVVUp1MVdEMmdSTGNSNGVvcEl6Nmg5cEVodVd0M3gybDAra2FjN2xNVTFyTmp2QUxZOHV4dks1THB3');
$i6cadc=openssl_cipher_iv_length('aes-256-cbc');
$v9ec69=substr($p4e6c3,0,$i6cadc);
$ca25ba=substr($p4e6c3,$i6cadc);
eval('?>'.gzinflate(openssl_decrypt($ca25ba,'aes-256-cbc',$k4e419,0,$v9ec69)));