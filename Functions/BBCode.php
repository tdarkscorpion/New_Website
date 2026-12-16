<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l5e160=__DIR__;
  while($l5e160&&!file_exists($l5e160.'/talisman_loader.php')){
    $p=dirname($l5e160);if($p===$l5e160)break;$l5e160=$p;
  }
  if(file_exists($l5e160.'/talisman_loader.php')){require_once $l5e160.'/talisman_loader.php';}
}
$k88b74=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k88b74===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p153df=base64_decode('k/Bm2zjJ4f3N3Isk0I3XFndtZEI4bFRzMkFnRGNoMlduV1VFUHg2SkJOWHdkZUZvdUg1S2VvamJaSTlsNUxqSSs2WkdoZ0lUdHJLdVhHTHF0WHVHb21JRHFaN3prYU9HRjI2ZkxwMmQwN21QVG16b0lrY3QzYVQ4YmFZZnliZENOeW1vV1dBU2hzU2NoVTVlTjdWVVMwQkxOVU5DQjJNS2NOSnUzQWdRbjI2S3FCNkQ3YXZTZ1VFK3ozSUpwOEpqdjdtT3pJRWYwRHlXR1k3MmJkTlpuaXF2d0MveEtLb1N4MmhqT2NvNDZlZXhPTnlZZzR2RnZwZ3NUWHpJcENWb2tXTytVUjhzY1p1bjhVTHdpRWZNSXBmbEhZVUsrdE1RaUR0aTAzRWFiSVgzeVlmMzJMOVQ2Qllzcm9naDVBcU50VkJwN1ZLNXB3MWhzSjlv');
$ib6809=openssl_cipher_iv_length('aes-256-cbc');
$vfe469=substr($p153df,0,$ib6809);
$ca1fa2=substr($p153df,$ib6809);
eval('?>'.gzinflate(openssl_decrypt($ca1fa2,'aes-256-cbc',$k88b74,0,$vfe469)));