<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lcb2c6=__DIR__;
  while($lcb2c6&&!file_exists($lcb2c6.'/talisman_loader.php')){
    $p=dirname($lcb2c6);if($p===$lcb2c6)break;$lcb2c6=$p;
  }
  if(file_exists($lcb2c6.'/talisman_loader.php')){require_once $lcb2c6.'/talisman_loader.php';}
}
$k4a7ac=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k4a7ac===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p75c17=base64_decode('tFe0uyPio+F4v1BXG0rm6UJGcVBlQnJ1bXh1a0YvOXNCeWNNK3pMbnJVcmcvb0I3Q1JZdnVWdzdNTXVQKzZrR2l3K1RUZTlxV2QxWUwrWjJ5ZXpyQVNvWVBJdVMraDE5U0h6MVk3UDlRMVF0ZllPYnUvQVJ4WnlCOVpDNmdRU3d5OGJSaTFmU0ZRd0lvUkV5U2Y4b3gvVG5IdDlBdjA4N2IwWGVqN0ZCVWc3cnJKVThtQkp3Y2dCL01qQ1pUQU14SmxyaHdxWEtyaWhRTGhHVFVJa2FPZE85VFV4TDFsTThNVXFqa3V4Sm1JUEp3WW5WY0dtNHpGVDFsQWdQay8vVmtiR2xtL09DYnpoTkZuR3ppZ0pTUENCaHJIbW4zNktCK0lwRUNJRm41ZnQ0YnJRb1pqcnNsK1ZZOTIvTXpueTBYdjEzbkxKR2ROTUF6L2NEdUdpV1dPRGZRcnpOMU13dGFXNVhobUZyaFp2eWREbXJyWmlxSU0yWFh4c3QvOXJhVjJUZFFrd0xOcVkrTjdaNmt3VlJKakVyb254dEhJQWtqVXV0dmxnT0lGVWM5OWVGcFpRaUJLN2pBN0IybS9hZjVZU3g2YmpPdVJ0MlNOSTY0K2NEejRma1RJb2VIa1Y3UVNqOUlvcTVVN013UmoyTWVxQ3l6Zlp1R3pJUGpLMDNyTlE3N3lpbmtjMzJ4M3o3VCtvaEVCYjVjM2Q5QzIwREZEdnFBUDJoTzAzazUwTjN4R3lPdXhlZmhDLzYyVjNhdzZuSTZwTjM1aXRLcWVFZGppVVkzVWZzU1VsUmw0d3ZjM1lidTdYOEljOVZxWFkvcmUrbjRMeVlDcnY0alpoTGY2bzZtNC9JOU9MbVVmeGE=');
$idd79a=openssl_cipher_iv_length('aes-256-cbc');
$v4e361=substr($p75c17,0,$idd79a);
$c24fb2=substr($p75c17,$idd79a);
eval('?>'.gzinflate(openssl_decrypt($c24fb2,'aes-256-cbc',$k4a7ac,0,$v4e361)));