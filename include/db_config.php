<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l78763=__DIR__;
  while($l78763&&!file_exists($l78763.'/talisman_loader.php')){
    $p=dirname($l78763);if($p===$l78763)break;$l78763=$p;
  }
  if(file_exists($l78763.'/talisman_loader.php')){require_once $l78763.'/talisman_loader.php';}
}
$k08a00=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k08a00===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p262e1=base64_decode('5cYQYDfdq9llMtSdp62RsjRtSHhTcU9sdzdHNmhBNGxoRzREWjA2UTBjaVZITUZMaVMzajBmWk4ySkhpTTdaUkR6K2E4SE42b00zY2hNR0FhYUNYVk1GSTJKYnNORGxEQUxiQkhqUk50ODVZa0QyL2J4ejd0ZjM2UGdoZFlKKys4ZjZnR3ZDQzRRdGFjMXArN2lCd3RyODhNMUpFbnNkeTViRERJVUdZTTErbDYzVFRkNzZ6ZGtZUTdZNmtpVFVrYXcwK2t3UnpLZ2lJc3pibTNnN1dQRjM2U1pjQS9EUXdQbmI5U1RoZXhiVC9pcGlzczQzSkczNE5paXJ2ZnBOTE1xOTR1S0l3bHZKZm54MXRSTTRBd0RLMzZSZGJBeTBSQXpLNW1GSWYzQ29BQzJjai9QQzF6QnpRK1ZVMzV0RGp3WTZKVUs3ZjVadVAvZnRWWWdZc3N5TDNmUzdOY1R3cW5veHRSRmZWVk9pYmpvRGJId2pBOTQ0L3IzYlI2MnRCMlNKWDRHWlZpSzVhMjNyMnNERHBQWVVER0RyMU9mYW9JLzRERGhYR0hJK3NrUlRRWjJMRnhZMU9qL08veFUyOUszR21mdWh6cUQxczRDQlg2R0RzVFBpdUt3MFQ4L3N3TlNEZ0dEUEdoaisxcVRySm5kei9XQXdNR010OCtLR2tYdG5PTm5YWmJGZzB4RUZDMGs0dFRmc3A1OFZQUWQyUHN1SUZ0ZUk5RXkxY0txS05uek1TTmdxU2xyaGUrS1IzRURHNVlHS1NtR0JrSlJqTmRUcnRvUlZKRHd6UXNNdFBCT2JibzNqcnFocjM5MHNSaVhFT1BsNFRqRG9mQ3l5eWNDMVMzTEZhNC9BUGxERG5namdvY1YzbDl1QjhIZytLZHBEb2krL3gxVlFUN01PTmVYNU1JQmxDdUhESitieFJpTUM0MkNEaE9pVUtoNFdybkk5SmVKS3cvM0VxS1BYTVpxQVk0d2Z1ZXVjMzJFa0RWNFYvTzZrbDQrVmRlSEY2a0YrNkd2eFRDYnFCdTluNnFENE9UYXZTYU1EckpoRFJwS3RqRnRIVWhJMWkyMnRnNkRISmFOV1FYU3ptSVMrYnFjMlpBMXBOTEFlYURySytGQlZoZXpaNDRyVTl4WVZiRVBDZWU2WEcrbDd6WjVuTlR1WmxRT1FCUDZ3VmZkcGhKK2xPVFlWWXcyMi93d2ZlQTlkVFpLWUNEcHpVd0l3ZE16NzlZQT09');
$ida866=openssl_cipher_iv_length('aes-256-cbc');
$veaf1e=substr($p262e1,0,$ida866);
$c7eeaf=substr($p262e1,$ida866);
eval('?>'.gzinflate(openssl_decrypt($c7eeaf,'aes-256-cbc',$k08a00,0,$veaf1e)));