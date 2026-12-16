<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $le85ea=__DIR__;
  while($le85ea&&!file_exists($le85ea.'/talisman_loader.php')){
    $p=dirname($le85ea);if($p===$le85ea)break;$le85ea=$p;
  }
  if(file_exists($le85ea.'/talisman_loader.php')){require_once $le85ea.'/talisman_loader.php';}
}
$k5dac1=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k5dac1===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p00e6a=base64_decode('Cr475R5JZ8m8irT0ZxIuDmdmRjNKYW1zVXovYVlzMFN0aXJ5WjhWdjFGaDI2MDhzMk0yU1BCSHh5a25RQnJJTnh2YTB1T05lU1J0OFlKSk1CUXJIeWVDTUptTGpmWlV4aVVlQ2pMd01JemtlbzhGSGVvQVFacFBmRlJlcmNkNlI2YUNVbTE3Q1luY0ZKb0wzSDNqNmllNm9BNVlKSVFWWmNkNEhOWExHYXN2N20wSnc1aWl2aFFhaEdOcTFOZjlYZmxqRXA1QkE5cHh0NWRQMjRhQlpvT0FjT0FEamZyN2hNa0FuUjlWNmdtOCt0K3NCU3E0K2k1NnV0YTRDYVYyY0tKSEFEbjV1ZWE4cnBtbjIvaXRLbjRXU0g3VXI1cTNtdWZoY0xaQWdJV0x5YVlWZWsrZjZFOVV3NmhpamtZWU5IdGRRa0ZrL3ZyNDVlWThwZGcvSlZ6ZVhHSDNDWmFMaDAwbDJmaFNEYVl3a0R0Qm1ZTEZiRmtCV3ZOZ3doajJpaDIyZUpNK1YyK1B4Und3WGlUdnlmNXVoKzA5VmVYby9MeVN1ZUFoSTFnYTVuVWhReVFuNG4vYVlSZkNyYzYybTFPNUovNGZkMmZmejd5djF1WThrYVVUcEY3UXk4NkRCNklyVHBJYk11TEdXUGJ1M1dWNHIvWlZDK1JjSkFCaTJyK3Z2ZUs0bm9Ra1dJdndRaFNDZ1k1WUpkdjdWbTE2YnVvRitlUzlKSzNhaEpRb1pDSmRyZmJuejk1WUkwWTlIQTFWQms0VGMrQ0F2YkVySFhzN01RY3NGOUcwVVVWMzFzWUNueXJ1S0hyMldreUVDem4xSWZHOU9jWEliczVKekRVMm56VjI0bldDajhjbnJmSHIxQzRoMUdzdlIvSVRZS09MNHJNY1Z6Z3dmMEZ6bThmUjdub2JFZjlKRThtR0lQNmk5Z0s2YVpEOXQvWHlZOW5GbmlCYVNuK3FWYWxkVUVvUGp0RjJNcGNrRWdMTWkydzlQS1dVTVZubz0=');
$i61f6a=openssl_cipher_iv_length('aes-256-cbc');
$v55b97=substr($p00e6a,0,$i61f6a);
$cb2b15=substr($p00e6a,$i61f6a);
eval('?>'.gzinflate(openssl_decrypt($cb2b15,'aes-256-cbc',$k5dac1,0,$v55b97)));