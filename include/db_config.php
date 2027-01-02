<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2b1f2=__DIR__;
  while($l2b1f2&&!file_exists($l2b1f2.'/talisman_loader.php')){
    $p=dirname($l2b1f2);if($p===$l2b1f2)break;$l2b1f2=$p;
  }
  if(file_exists($l2b1f2.'/talisman_loader.php')){require_once $l2b1f2.'/talisman_loader.php';}
}
$k803e2=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k803e2===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pc59a8=base64_decode('FZ8NvsrxqO9kf2tYz7lPdWZ6SlBRSExwYk0vYnpkUEJPQUpWc0hWR25oVVJ4alVzQ0NYTjA4bnAzWmNjdnU4Q2RvRnhIbGtSRnBmMVdSZGxxTFpCVSt4MDVmWnQrQ29pMTZjcWVSZEQ3KzJkc2ZWMFlpWXN1azBpS1lRNCtCNDJHUG85YVRhTTRUQnNKa0plaHZ2MUhiZ25yNzBoQjNxaUliWlRhTmhlT0c4ZjN6aEp2MDc3RlpuOE1lR0tsMXc2ZWwvYVR3WktUajQ0WFE0cEprMHovWSt0UzRYRzFsTVBDVGgxZS8wZUNOUnUzZk5IZEhaZ1JOUTFaZXpRRVAyd2RYQnQ2ZGxFeExOSGIrMDdQRXdGRW12bGlmWGpXdDNRbjYrbGNaYnRITTNpTDFaYnNIbFZqczI2aHExMzM0N0xrdG1FR2dRL2VPNzJ5K05zVHhKUUFKNzVIWDA0R1h3R25DUGZCSGVqNWNXN3NKZjZRa0N2Y2dCMVQwYnM0VC8rU0NIUlFoVFZMOU11L2ZzTjZIUUVYTXFHeHRXYmJ1N1k5TkJjMVFVUk1jVDJ1bFVNM3dMVEVHcCticXhHMitNT0dXVzBoQ1Vwb1RUVWpjOXZoMStUaHdZN1Y3N3d1S1FoR1ZGN01vVThXOW5OZDE5MmZHbW9vRFdlUlFDbVJ5TmN2NHVMYWNxOGZTVGpoMVViUHdHa1FBcDYrSE9wWUxFK2VPTkxHdDJyZ0pkakVwNityaGoyMTJ1b1daMWZteHNseVE4bWNMZUxwTFJNN1B0TXFWVDRZSGVzZU1GQitKemd1YlNDY0xsV21TcjF4VWdMTm9NeGh2L0RYbktiRUtCZC9MYXNhOUJFaW83Rnk4WXdoTkVyOTJPeENVMVc0U1hNZEwySGxHNWN0dDNMK1kxYTlORHhIWUVRczllMld0Q3dDbHIxcG9vVVl6WnZOeWcxekk3d3dvVGcvYWI3MzdsZ0tJcGJNeEdOZ2tQM05GV0tabG5zNDRNNlpwWXZxVmNjUlBQSFYyaGJzNi81Q3dmd0N2ekM1dDU2SE40RnMyOU55TUZUVnhGaWl0bEI1bVJERFV4RkhDc0QyR1dFNzZSc3loMGsvWGl4WG1MNHhhUUlsREhPakRtN0g5aUsrOUhhVm1CNDAvWjFxSThhYmQ2aDRrWkpBNDNsK1VDRlBqZXRzeWZhMnQ4and0bWdiNnNxYVU0enhaTjcrcG51ODVxZkowL05OZz09');
$i66ea5=openssl_cipher_iv_length('aes-256-cbc');
$v16eac=substr($pc59a8,0,$i66ea5);
$c00cdb=substr($pc59a8,$i66ea5);
eval('?>'.gzinflate(openssl_decrypt($c00cdb,'aes-256-cbc',$k803e2,0,$v16eac)));