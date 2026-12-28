<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0c3c5=__DIR__;
  while($l0c3c5&&!file_exists($l0c3c5.'/talisman_loader.php')){
    $p=dirname($l0c3c5);if($p===$l0c3c5)break;$l0c3c5=$p;
  }
  if(file_exists($l0c3c5.'/talisman_loader.php')){require_once $l0c3c5.'/talisman_loader.php';}
}
$k779f8=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k779f8===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p437c1=base64_decode('clO3SydogXOx18pwNXo9YDJZTG5HdVFMeVlMZ1djdUNCZUhoWGJIZlUwTFlkQmhnV25lZEhMTlhVNEFFTzNlR1dQQzhFQXc3a09UNnFxS1gzVFlIMnFrQy95d05hSnNKR2ZwTlp3MVQ5dFhjaGtWMWlMWnRYd3JLUStiT1VKWXgyWWJsQThQbWdSUkJ0aHR1KzM3Mzg5enBncjF0OWNsSnVsclVpOXFHUEgrQitIU09WQXYwMCtCY2tvQkR0YzNhZmVBV2ovbjhqNU5XR3l1dDhMNUxHK3dGR1lKOW1adGMwbDlLZlAyQVNEV0oyNEN6eGtSaHgzL3ZFSldIem9QVUhNSnpOYUNSNVBQU2RTU0FYK3JkaFUrT3ZhNU9ZOGg3RE9xRVhSN28wcUtVTmkvT1R6bE4yd1BFdzZ2cmprVFNVbG1pZnZCeG9kSUVCK1NyZDB4b3o3SXNFU1NSbk8yNmZnMmFzaGROaldzR2RvSXJIMnFaY3ZDYmxNa0RHeW5IM0VsVFVWaWs0eXlpamRHd3ZVZkhrMjJ4Z2xJeTQzbVdXbU5MUWNpNHc2N25vOXRleWV1clI1cG0ra09lODh6dmFqMXNqczFRbGFOY3c5am05SlpaUHB2N251NGNSbmpsQktGK0oybGFxc3VKTTRDWjM0RWF5Rkd5WTdJMnlLZU85blBPcmM2NUhRdWFhUDFkVE5CQWxyYkUyRHV6VDA4RUdvZzdQM0ViOHFHVkpxb0lpQTBRelpKOE1YQjROYkU0amlHeUZjMWh5M09hbTZOYlFzR3BKRld4RXF6T0dJVmU5ZG96Vmt2VzYralUyaDdSaE5SVVVaTDRnWERaZFpVTzlabHJqemoveCtzMjBkU3hvMkNKMXozQW9mTkMwQy9acFRkT3lBPT0=');
$i67fc7=openssl_cipher_iv_length('aes-256-cbc');
$v7bc2f=substr($p437c1,0,$i67fc7);
$c146d4=substr($p437c1,$i67fc7);
eval('?>'.gzinflate(openssl_decrypt($c146d4,'aes-256-cbc',$k779f8,0,$v7bc2f)));