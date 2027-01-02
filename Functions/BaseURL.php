<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0d9e8=__DIR__;
  while($l0d9e8&&!file_exists($l0d9e8.'/talisman_loader.php')){
    $p=dirname($l0d9e8);if($p===$l0d9e8)break;$l0d9e8=$p;
  }
  if(file_exists($l0d9e8.'/talisman_loader.php')){require_once $l0d9e8.'/talisman_loader.php';}
}
$k92358=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k92358===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9ca55=base64_decode('IGm3nYbtlNlmXrR99D4rQ3U1S1E5OWpieFRnQmpKeCtXbGpmMkwxdy9OcG01KzlCYWJLR1ZKMWloRlVoSmVtV0x2WS9RRHdwM2E2SDJxZmNJbGd6Vk9GM3gxYWJpeXV5ZnpkWnAydkkzNE42M3ZQNUZudFZ3NnpIVUYxc0RZZ3ArcW04TkQ3VHJPZnhMS281bHpNcXgzYWwyUThBU0c3OHVaWEdUUGJ0YVgrVEtxSFQ0WFc2WU1QTklYQVg4UGM5ejhnc3dwektyVVBTQTlvRkFkVWpsMXBGb3dBdTBiTUtXNU5saE9UTjVwTkJPcUhYMDJFbU9aRzFURWlwMHFHS1ZibnFPU3R1MVlKT0xhNmMxQnBQa05JRWdpL1phOVJScUlNbVJtVEdpMmwzblR6RXpQbGFlMTFFeUw1Qmt4dDM2T1UwakJsRUdqMGVLTmtlVEV5NHJrZHJYdkdvVVBZUDRNc1IxOURVUk9SZlFKVTluMFduMVBKejEzSDBoUnVyY3QvSk5HMnRHYlZmK0lXSXNSbEF2YkxoYjFhTkpVWmpFbGFuTjhUSGtDWXhNMHZxVERKUVJiWmZlT1RPRU9uSG5pQVUwckphcFNwUE5TZk9maTFqM1E5YXc1YW90Nk0rOHVVYUhKUG0xb3ZyMklmZDBCZWpSQmlWRDJWVnU2N2pxVTFkNGp4cjMweGVsNWxwcEo4MnhucVNkWm1WTlZyK3NiTTN1VkpwMDlvZ204ZmxxdFQzbXk4OXJKWEJpZ0Iwck1VRjZTZkJXQlFQZTl4eWlidTNXOVFsYzR2NzVvNUhkK1Jkb0RKQ21sMXk4YU1sZ1FLdWJ2cWxZYU03cnFhcXh4aTZEeFQ2eGNjei9zQ2g=');
$ief3a1=openssl_cipher_iv_length('aes-256-cbc');
$v3ed8b=substr($p9ca55,0,$ief3a1);
$c98329=substr($p9ca55,$ief3a1);
eval('?>'.gzinflate(openssl_decrypt($c98329,'aes-256-cbc',$k92358,0,$v3ed8b)));