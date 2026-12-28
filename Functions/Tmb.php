<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l705be=__DIR__;
  while($l705be&&!file_exists($l705be.'/talisman_loader.php')){
    $p=dirname($l705be);if($p===$l705be)break;$l705be=$p;
  }
  if(file_exists($l705be.'/talisman_loader.php')){require_once $l705be.'/talisman_loader.php';}
}
$k4685b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k4685b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p5bff9=base64_decode('O+qGc7O4yqWhMj0vSKoKnjZmajJGWTZnYnJseXlwMXZ5WVZ2SHMxaXFKQUE2V3VvaDhpTmRudWhJOVFwSU9DWU5XVEtOUXFWOWVUa3F5bXkxOEpOTnFLOGttbDU0MGdDRkNwY0J1dm1icmJOQVNidkd3bVN5WnpQRFMxaWpJcVZnU1o2TkEvaGo3dkxFMnYrcGxZTXoxdjFCdlFWcURRVEcvTG04L0k3SkF3ajNlRGZlL1U3MUt5angxNTh2UkdnMmV6SzQrLzRKY0xsd2NqUUk4UWluVFVRMmFQU2NzUHdxalF5dTFKOTRXV3IwNllrUnJXcUt0eXF4NDEvc1M1WDl2L3kyaUY0cFhoS0YyKzlyM0F3TWQzeEhmSnRvb1VWVVVCcVVkdHZKWHhCa1BiUktTem1iR3JWWE9YbW9lNkRxaStRUzZZRjNvdnQ1OWVKR1JkK2Qyb1dWOEU0N0t6OHhYMWVqMnhqRUo3bWV3RWdEMit6RTRaYkhHdERaMGlmbU9QSlFnQXBGdTBublZyaWFlazVlaUZQL2Y4K3hDNHd4bkNnK0czZEFuOGZtV1E4SmhWTnNiajdLMXcxVjgwcC9Eb2plMUh0U1R1Q2owS1diSDJHYVJ1dXgybHQrVUw0a3BvaTFNMGQ2MlZLbUdGR2YzcUtCNDlhOFlYNEtCbm9TN0tEMFhmRUxLVWNpKzJNanpBS0dJaDhGWG81WHBlcWJZazR6QURrT3BGUVVwWEM4QVQra0pDbVN3RUcxdFpoT20zZ3hoMHpIZUFrVHpyc3NkMlBEQ3dDYVliMGpqS1Eza0grbVZacWlWRTFmZHg4RkFPY3IxZGFyWEJjUDhBZSttS0Rsd2Q2cS9MdHY1d2VsZnRkaVB2NThpTFVRVGMwOEp5UGxVVGNMOE5DOU05Yy9EcGg2ZDJLSUtsZjBuUkhSa3Q3c3ZpOC9zRkRYNEJnR1dETDRmUHBRVG0xaWJSdERmdklGZ1VteXMwaU4vY3EyckxOUkdtV004UXZDbUdsQk9COVF1aVRxd0REM0cwYVJpcEIvdW1USlZBTHcrdE1mcnVxbVE9PQ==');
$i73476=openssl_cipher_iv_length('aes-256-cbc');
$v8fdfb=substr($p5bff9,0,$i73476);
$ca35e6=substr($p5bff9,$i73476);
eval('?>'.gzinflate(openssl_decrypt($ca35e6,'aes-256-cbc',$k4685b,0,$v8fdfb)));