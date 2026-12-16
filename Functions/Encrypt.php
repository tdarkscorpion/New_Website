<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ld9c38=__DIR__;
  while($ld9c38&&!file_exists($ld9c38.'/talisman_loader.php')){
    $p=dirname($ld9c38);if($p===$ld9c38)break;$ld9c38=$p;
  }
  if(file_exists($ld9c38.'/talisman_loader.php')){require_once $ld9c38.'/talisman_loader.php';}
}
$k9a2fb=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k9a2fb===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4fe19=base64_decode('8wkiE/+rVGNmtFqxNQmSak0vcVJXLzBjU3IrM0RJQzE3aWZ0U05tRE1NSEQvMTZmZHBOS2l5MXZoeGpVUnY4K1M5YkZZNzdVRUQ0bkliUWtJelJZeExwSGN4QmE5SnJ0YjVJcUhnelVqWXFuNXl5d0FrOXJlWE4zUXZXT0xSM29JTWhxL2x1dXhXc3Z2NFNNM1l3ZHJ2cmdvL2Q5TVJRazQvK3JnWXJoNnlsUFpLbVdVZHlEZDBRL3ltNlZ4WGp6MmYreVkrZ2VuTVgyL0RuOFYxUDVtTHNlanE0d3F6ZUZwUzF5SzVickJPUUZCYlRYSTZCUHd6SUZLNUZnQTRXZnZ0Wmc2a2p1RHpMNmVYcVFjYjNHRXo0M2FLLzNETDFVWmhlQ25IeDZ0cU5MM2F0UnQreXdFdzRlWVJuOWczdks1S2IyVGpGaWF5UUhtd2NmeXZyeHJab2hFemw1QytVVmpyUXRXc0s4OXZCeFVDRlJjSlVXNVBubEJKWmRHdSt5QkFHdEdJOGRPRHpVMlVQMTAwZ3BzZmNzeGVhOWtZWkk0NmJwZFRuQU5pMk5sbXFtT3Q2L2dhczV3akFqS2R1Y3ptaEIzWWIwbCtacFlySGk=');
$i1a89c=openssl_cipher_iv_length('aes-256-cbc');
$vfe9dc=substr($p4fe19,0,$i1a89c);
$c6f5fe=substr($p4fe19,$i1a89c);
eval('?>'.gzinflate(openssl_decrypt($c6f5fe,'aes-256-cbc',$k9a2fb,0,$vfe9dc)));