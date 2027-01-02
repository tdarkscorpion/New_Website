<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l3fcb1=__DIR__;
  while($l3fcb1&&!file_exists($l3fcb1.'/talisman_loader.php')){
    $p=dirname($l3fcb1);if($p===$l3fcb1)break;$l3fcb1=$p;
  }
  if(file_exists($l3fcb1.'/talisman_loader.php')){require_once $l3fcb1.'/talisman_loader.php';}
}
$k6d42a=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k6d42a===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p86720=base64_decode('uztryNk9Mln3T9yO3naAlEp2eDNhZWYxTlFLc1EzWHN2VTR4enlEelV2RTJNQVVMZDRLY0tVQnpNM3Y0R1oyL0YzV1JBdGxHWENjZklsb1Q0aUhwL2RkbklXWnk4Tm4zOVZWSnJvMmVmMU5PRGcvNWZhNy8rdDZGR2ZRUVFQdHFNVHlWd1I2U1ZuZzQ5Q2J5eFJxbHFnaUFWVmdBcm1kMkRqQW1jV3RBc0Vta0h6TStqZGJVS3hQd2lBNnBWSUdvMU1WY3YvNHFRQkZVZTUxcHRXWGtSVXJCbmpnWUtjTVdTK3hYUDgwemRKMzhrTDQydTQ1Q0xhTTZqdkljWGUxeUxmdFI0eWNNWWZtRjNrRTdBUzlYM0ZyRUQ4dm9JQkZyWCsrbzBSci9JQnFxamlUR3B4U1BHeWp2a0FWeWVpWHc1OU1SQ3c0TWRTd0d3KzlsYWNlOUd1MExFbGE0aTJHMFU2dENPMzNkalVyeDFMaDk5ZTBIRFdKcEFOTT0=');
$i30cea=openssl_cipher_iv_length('aes-256-cbc');
$v52d6f=substr($p86720,0,$i30cea);
$c50aee=substr($p86720,$i30cea);
eval('?>'.gzinflate(openssl_decrypt($c50aee,'aes-256-cbc',$k6d42a,0,$v52d6f)));