<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $la68a6=__DIR__;
  while($la68a6&&!file_exists($la68a6.'/talisman_loader.php')){
    $p=dirname($la68a6);if($p===$la68a6)break;$la68a6=$p;
  }
  if(file_exists($la68a6.'/talisman_loader.php')){require_once $la68a6.'/talisman_loader.php';}
}
$k80f10=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k80f10===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p0a76b=base64_decode('gTZCzvDjhG3Q5Qq2Tp6O90hmVjBtZlJPUGRUcTVVaGZPTEdXQ291Qk9XeHd0UW1nd3hzYTNSR1E5cld3NlZ6Vm5VRGlTRlNtMStiVzlmQlZ3Z0hXQnpMMmtINm5vcUQ5SVMyWTNscmg4Q1RqN1pPSjdEQ3k2M3pkWG5lNXRPdlhvK3dIbWQrSXVvWG5TN2RFMzlPT0JSMVpuMzlmN1V2OFB1TGJZeWNXRjlVZCtJRWJnclJEKzk4QzQvNU1IUVROVkRqSVZvZk5KZndETlc1THpsVmFiWE1YSHhkYitURFNzdWsrOURVelJFT3E2ellOVTZwZG0rTFhaVmFSRWFjZlAzd05keC8rQkphN0M2NDd1WFBLZlZtb0JkRzVHTURMcG54cTV6S0REQXlhVFVoVW1VYjJjemdQbm90RzFKT2NLSnpLcEs4SmNSVmZ2eUNYNDUrUGtCK0U1UDlWTEhnK0xzSWV3UHIySDRyeEQ0RUNEL1JiK2dFODRqclp5OGZFcTZDMTFqQWtxMHFhak1pQXNKOHl1RlIzbXRYSWlGTFRJdGpFN0d5WGVad09QSkRJYXlPMlpOb29wdXZmOGpaSEtneTlmYU96ZElualRqdXVUdURMampSYkxxTEExMjZ3R0dMcnRCUE9vQVFyOWZReWVST0g5eFdsU1VKWXVidTdtam4ybHNLckkwODNJYVcvdGlaL2twdllrQU5nVkJDbGJWN05vNUhQOTRLUGk0QmU2a0lrMnI4VnpZYk5OT01yOXhtVHd4cmh2L0duTG9QYjNzMFFYSDk0SDl3a1crOGtVdmlpbWEwS0hhRXo1M0lST2Z4dThGV2VHcnVaNFdHQ3k3MEZlVStJaW5TbDFjWnpXNmhud0JjZ21KWlUxaEt0cG1qWXEvOHpwd0ZZNFBmR0Z5ZEVndFVjTUgwV20zVU5GSktQYWdvNjlUaGlIRmFsMllETkhPbURGVXA3eUQ5anFLZjdsbWZCcDRPTTZVQU9yK0lpZmpQWWhxZDZCVEdicXZnb2hqaUN2K3g0NXVBMk9pSlFCY0tXUXN1SnhQYkg4SjR4V0w5MUc2QmEyNHJ1dzVUTm9QSnZ2bTQ2ZlpTeWV6eTJ1ZEJhMXhFUlRvb2R0cVB5N0tOS3dGVlE1UklGN3pVRWpBPT0=');
$ia7f88=openssl_cipher_iv_length('aes-256-cbc');
$v02f06=substr($p0a76b,0,$ia7f88);
$c70acb=substr($p0a76b,$ia7f88);
eval('?>'.gzinflate(openssl_decrypt($c70acb,'aes-256-cbc',$k80f10,0,$v02f06)));