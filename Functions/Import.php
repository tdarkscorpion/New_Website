<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf9a6b=__DIR__;
  while($lf9a6b&&!file_exists($lf9a6b.'/talisman_loader.php')){
    $p=dirname($lf9a6b);if($p===$lf9a6b)break;$lf9a6b=$p;
  }
  if(file_exists($lf9a6b.'/talisman_loader.php')){require_once $lf9a6b.'/talisman_loader.php';}
}
$k58ba6=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k58ba6===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$peaebb=base64_decode('j/AzZm5dfrZ05h5WxfaPGWd4am9lcGJwak0rS01Ocnl4ek9CRGRXM3IzbmlvZUJReEtYL2I3UlZKYmMwTUl2LzBvWlVYU3NaOS9QcVprVE5kWTBhTkZKSUZJUVVzWG94dDRQMnVPdWJ4dlJhU0xNRFNhTXliNTh6R2F2aWdROWZERm12NmcxaVRka3dJQXJqUDZLT1pIK1lSYnZpd2w5SWVXQWpkTm5MTzJQMG9RRS9RTUdkdXI0NGpld0FDaVdIaUZreHgwc0F4MTlQK3RRTS9zeXhFRDI0bkMrZ3RCbXBSbVJHZ3diSjhIZi8zUGtaRkhoSStlaldkVXRydWpkKzMwM2RlcDREV0tuYUlqN2tXSllBSEpYM2JNT3RmUE16VTI5TldDOHhDK1ZqTzVXNkRDRnBDajdHRDdQVHpDZUE2bWtmc2p1ZDdLcTBFeVdYV3hNQmR6MldWWjFYL1BpMUMvUTdzL282R2F4dmQ2Tnk2RkRBbmN5RG1UVGVESmUxRkZiM2FWY2FONlBjOEl5UndMVmltenhERGR1bkRuZEdtcGxDOWJTT21sa0hSQjRKQS9mSFQwY1FIWlcxV1c5Q0dzNTVlazB0VEJTaFhNVXV0aVBJR0c2Tks5N0YvK0wzR3RNeXVmTjd0S1VwZWdDOWU2aEYzWFhERmlNVHZqZGU3ZHltYW1jTFZkTHhjZkJy');
$i1dec5=openssl_cipher_iv_length('aes-256-cbc');
$v33a65=substr($peaebb,0,$i1dec5);
$cd6976=substr($peaebb,$i1dec5);
eval('?>'.gzinflate(openssl_decrypt($cd6976,'aes-256-cbc',$k58ba6,0,$v33a65)));