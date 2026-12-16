<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l91688=__DIR__;
  while($l91688&&!file_exists($l91688.'/talisman_loader.php')){
    $p=dirname($l91688);if($p===$l91688)break;$l91688=$p;
  }
  if(file_exists($l91688.'/talisman_loader.php')){require_once $l91688.'/talisman_loader.php';}
}
$kf9ad5=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf9ad5===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p529f0=base64_decode('Ul1sgZ2hX8/DVTV7tLrAfGRSMWVmeXlFVUNnS1F0eVBSRWZnRTlXeENENGJYd0xoclNOZFdRMEh6dGlVR3ZVZ3lmN0lZakVNdFRnSVoyYVVkVVpKZHBBaWlsZ0JrZnU3SnJWaFVQYUY2clgraEpKQm45aFdKeUZvRHljbkVoOGw2Q09CRjZqN1N0eFNudDE2Wkh2NGFEUzFVeHg5UFlmVmNsS1ZZbS9oTWQ5OXM4QXdxbWRvcmxLdFJkUWRRcVJybDJEaVU0emwrSUFBWWhRb2ZFZlFHd0hEUkFlUHVDK3VWMWkwQjlpODAybEJxSnFxUVpBRGVBYUxBTWtKZFZVdldrQjZ0NmZCR21qOGs2U0h5bEdvU3llVytLZFdsMVhmOTZWMm9ITGVZVnRxYWRwM0lveXA5Sk4xQzA5WnZWbjdvaE1EMjNlUi9GYVhNRzdST1lvNEpJNXFUTk8rbTkwQlVuSUM5RWdLcmpBSWxXdEZldzlTVnJhSml1V0QrbUdBMGtqbXV3Nnh5clV1bmlxcDJ6RTljOW1GTFdqa25GaGlrSnIxam1LUzBkbmVoY1hrOVRTTm1PanVWZitwbzJxN2Z0Q2tzUk5UazBRdmxHMmNpMlFqNENKOWVlR081aHNGL0ZEenU3N3A2ZnFBRHEyWTBqcklVQ1NlMU9JNk55QXhzTVIrZ00xRDJnMDQySWJNdHNkbDhsUXdhdVJESGF1NjV0MjdoQWtrbjh4bENPdjc5UGJlaHdHcEhhbmk1eUcydEpOQUQxZ3FJQ2wxelQyazR4Ty9Fb2NPUzNhLzR5QVlmaTdBR1pYcGxMZm95VWlsV0laUlV0U0hqWnZPcDM5a1FzWWRyMjB4TEllVzJTazE=');
$if5d95=openssl_cipher_iv_length('aes-256-cbc');
$va2c7c=substr($p529f0,0,$if5d95);
$c291cd=substr($p529f0,$if5d95);
eval('?>'.gzinflate(openssl_decrypt($c291cd,'aes-256-cbc',$kf9ad5,0,$va2c7c)));