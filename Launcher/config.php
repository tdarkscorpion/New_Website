<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l21599=__DIR__;
  while($l21599&&!file_exists($l21599.'/talisman_loader.php')){
    $p=dirname($l21599);if($p===$l21599)break;$l21599=$p;
  }
  if(file_exists($l21599.'/talisman_loader.php')){require_once $l21599.'/talisman_loader.php';}
}
$k2a1da=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2a1da===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9d59f=base64_decode('WGaiu8+xRbAjydrCcVohHytndFpORncrYzR4RU5IOC9yeFE2eTA1K053NlJHZ28yZHFxVWIrbXdwOFVYQjNyRHBhalVUYjZtQjV6VnpTY3VrWmRrR3pyNUxuQ0xzTVFsbDY0Q1I4ZnoxV3RqendkK3pWVjV4TC9pRmFZVG9lQk83VzNldTBFbjgrcGU4UEdUWVdkMkUxQkM1cmJvTUt5SVEza3o1Qm9MSGoyWUt5emxwN09LVmhEeFpyc2NndXV5S2k5Mkx0YjdsVWd2Rjk3ZFA5UnBkYVVYakNoaUEycVdEL3NwbDd2Mmo3YWxBMGE0VzlTUC8xRkVRRnNFdVJWWVh1a2VrQzV4MEwvcmdKcXF3YkdMalg4Y0FRWjMrQ0ZsTGtJSFJlZW02Z2YvQmVRdjZDWkJqVFJrUkxJPQ==');
$i2b306=openssl_cipher_iv_length('aes-256-cbc');
$v5d55c=substr($p9d59f,0,$i2b306);
$c865ac=substr($p9d59f,$i2b306);
eval('?>'.gzinflate(openssl_decrypt($c865ac,'aes-256-cbc',$k2a1da,0,$v5d55c)));