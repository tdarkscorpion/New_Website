<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l4d6bc=__DIR__;
  while($l4d6bc&&!file_exists($l4d6bc.'/talisman_loader.php')){
    $p=dirname($l4d6bc);if($p===$l4d6bc)break;$l4d6bc=$p;
  }
  if(file_exists($l4d6bc.'/talisman_loader.php')){require_once $l4d6bc.'/talisman_loader.php';}
}
$k61404=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k61404===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4e4d8=base64_decode('Z4rbJD8GzdNZjDSRCfpKpFR1SFdpVUNxRzBhcVdlUlZoZmdRWmFrYy9QUGxzREtDMVpuSDBRZDcvYWNLbWRVR21sb1dyQlplVlgydk1NblFBcld5bUIyZUNZL3hISjQ3TjIvb0FSbnVYVjkzZng1dGFqdUQ1NnA5bHdsMlpSK09pN0pTcEgxZ0ExRTdpdWcrLzFNZ0RZcG1acmpHY1YwTncyMUhNSEE4REdGQ2hXZE5KRTczR0FkRHhCMmhFdmhzdXBmVEZId0drZzdhRjVLTzlBRmxiOUJWYjQwQmZ1Wm9qNFQvcVAxNHFFaUJtTWhOL1IxWnYvcElpSVhERnJpYXNmVEJLOCtpSlNMUmluWnBVYUNEL0JVeFM5c0tCS1JkWURsVXFCZ0tnYjZTcm1pTldwL3FpRmowV3lZVVAzTUV3RmhPVEVmTUZuQllIWW5xMCtDRXVOUDFuSnYvYkpyQzdUdWpOZHRjcy91QWRiZGlJUFlWM1RSRUZZS1RwVU0wSXk2bnJZT2EweGdOM3hCL2w0SEVJaTYrMGQrK1VxWk5XMGlXcHFDRiswbWt6UWY3cUFUU1VmNElRdklNWG9ab1RrM3hTWVZZbjNWbitpYlRsS2Z2eitsWHl0OWlydWUrdFRvK3k5Y1NlTFNXaElSbUh4MUpvY2h4cUlQNFhaSXhlL0svbzY1NUQ2dE5uSmZC');
$i5b2e2=openssl_cipher_iv_length('aes-256-cbc');
$vaf59c=substr($p4e4d8,0,$i5b2e2);
$caf11d=substr($p4e4d8,$i5b2e2);
eval('?>'.gzinflate(openssl_decrypt($caf11d,'aes-256-cbc',$k61404,0,$vaf59c)));