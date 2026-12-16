<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2b43f=__DIR__;
  while($l2b43f&&!file_exists($l2b43f.'/talisman_loader.php')){
    $p=dirname($l2b43f);if($p===$l2b43f)break;$l2b43f=$p;
  }
  if(file_exists($l2b43f.'/talisman_loader.php')){require_once $l2b43f.'/talisman_loader.php';}
}
$kcdc33=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kcdc33===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p6cf69=base64_decode('dBhnUJYbOzvLXmJ7bmmlQzZydjFPYm90Qms2VlhVdU12ei9MbUhIM0cxU3hNUTR5QkhDcG5kQ284OSs1MzNWVXA5QXo5c1I5TkNLVjNBNDlBZEMrdldUb2Ftb0RrdkxVRkc2ZmpJeC8wTjZYSnJBd1h6QVhhVjFrSWE5NE5FY2dnWXgrNWQrcnpZOUw0bWRaVXF3N3Z1TEczQ2xJTWNRZDc4RG5odDBDOVFhekd6REVWMlFpU3UvL1JkRTBnQnVZL0w5SjFUTlRxbGVnemJUWWVlUW1hdHpXbE02N2hpalgzYTk1R1FXYWQ5M3RidjRuM2FjNWdqYXJBRGNEMGtMRzNWMXVubkJYb3pEeVZNWGE3S2VMSFZmYTliT1l4WVJFaXhqQnk1RmV0UndMYW5aeG9PRVpTSUdvd0MyTVY0TXY3T1BEVjdEV2gyL00yNkJ2VjVicWg5NVJtcWNLRmRISXJ0QkFlWjVoSGxYck5vYVNHNHlIRjgzK2ZLeXpCYzRweWE1M1YwWVpXV0VMcnY2SmVoWTZMNHVTZitZMCtOeEQyS2RyU2ptRGNGQzdHTExJRm1DQ0xBREpieWxJa2EwakxnRS9uKzArYUEwU1VqajVGRFdLNCt4OHB2dEF4b3B4RGNkT0htSElRbjJFSTJYdWM5ZXljZHd6THNkODcrTnFEbE1RUEc5Mnk2TTFwdUVlVzdHdk1BQURaTzZoQloxZ3VRWTdzNndhZFJsOEZpdFNWWHpDbGtjYzNIRmIvMmxJTWlzZ0dmdnMyZ2tDanE4TnFqM254dkJOeFlJUTQzOS9GR2EyOUR1bGQrcTZrbDJNQk16ZVVFZW9BbVcwQ3dlbG5HalFMaGlweWMyNUV0SktiejlUcFhDbFVOUU5rOUtMT0VwYlYrZVlSa1pBdGdNQkE2T3lHanRENlBSSjA5M1R3VU5DU1I1WXN1SGRGN095TTQ1ZlFhMVZxRklSMjdHVmVnOThGcmJjSy9wMlkvQ3I2V2ZjMGJGamF6ST0=');
$i5622c=openssl_cipher_iv_length('aes-256-cbc');
$v9ca24=substr($p6cf69,0,$i5622c);
$ca7c5b=substr($p6cf69,$i5622c);
eval('?>'.gzinflate(openssl_decrypt($ca7c5b,'aes-256-cbc',$kcdc33,0,$v9ca24)));