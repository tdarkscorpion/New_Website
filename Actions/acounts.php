<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l6e1c3=__DIR__;
  while($l6e1c3&&!file_exists($l6e1c3.'/talisman_loader.php')){
    $p=dirname($l6e1c3);if($p===$l6e1c3)break;$l6e1c3=$p;
  }
  if(file_exists($l6e1c3.'/talisman_loader.php')){require_once $l6e1c3.'/talisman_loader.php';}
}
$k89224=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k89224===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4b459=base64_decode('9aF8nQYd/EdU64heOsvrjWRZenFseXU3WWVSQk1uZVVzM2M0K3BwNTBIeGFrRFVTVm5Ga09yN3pKYzIxSllJUHNNSWlrWkdCQVpVTXQxSUp4U3pIeERnc05rcnpST2NIbTZYVGlXNUNRL3ZzSUc1d1lzMnNKM0JidUYxOHhKcWZJYzMvb3pHYnFOc2htRURRR21WYmoxTXNNNDFsbzBXbEdGRE4wdGN2eWRuelZVY29ReGFRL0MwQ1d4QWdhODFxYmZaOHpoZnAvNUU0Ym40OVNPbHhXOS8xbXVhbVhLZWV1TEwzWW5vZHRhTStLQU1hMXFGcUtRMzlTQ0xYWU5BRElZa1ZhWWJSQ29XT3VaZWE4bTZtdk9PWmpZSituWGh4d0N0dWdVU3oySEN1VFJvSnRFbnp0eG44Z2NtR2hPd2swN0VmbTMzSGdUUHdaM0ZjcUorL0dla1JJZjRqaFo4V2tXMER2Z0Z5eEpGYThHMUZvSGRJOUVWajNjSXV3NzNKZGhVRmc4WHoxQWNxL3JkNEtSdkJCOGJ2WEovc2c0eTFpcTViTDliZ3loWTUwT1VGd1ZXSFRkRzNybCtySFgxVytzUUtFby9TaG9XTXlSakdCWlEvNmtBRCtvNWNhaDQvRnRvRWMvWUsyNW5HZnpvWFQ2UlpMZVNZOXlPVWxENnlCSElNRnZKWUFBaUtXWkFVN3NwNnZJd21jaTlpajF0ajFZM2s5YnJNQnBaSlFHODRKd3RTV2hsbzduVEZoc2dLVWpvWXBvejdhRzNnbm53d2s2dXNRSGsrZ3RIWGdXdWZtMFMxVTBkSHZ5Vlluem1aaWVuTUNsakxseVZTMmFYdTF0T1E0YnF4Z3lCbTZaeEt4ekd6NUpGU3pMOCtFTkJBMUVsTVRGR3VuNmFLOFpSS3JwNlNPWmFIdjlOYU8rN2VvaWJIMG5LenNBVDNCZ0MyakRlUUFuT0dsSDRKTCs4ZU9UR2VEMHFFUXZMK2RUUEtrM2hDS0hHS1ZxTkRpT0k2dndVR2tnQ3o2QXI0RndUU2loNTZ2K0hwa24zS1k3dzlLbjNvK0dhM1BDRFhzWEpCanE3dk8vSkZyemJEb1VrN2FGRnBYemxHemhvTFd3VHdZWXc3UVM2MnRpNXlpUUpsWFF2SjhBPT0=');
$ibbf19=openssl_cipher_iv_length('aes-256-cbc');
$vc1387=substr($p4b459,0,$ibbf19);
$cb0a8c=substr($p4b459,$ibbf19);
eval('?>'.gzinflate(openssl_decrypt($cb0a8c,'aes-256-cbc',$k89224,0,$vc1387)));