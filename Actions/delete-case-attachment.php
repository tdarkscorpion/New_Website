<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb280c=__DIR__;
  while($lb280c&&!file_exists($lb280c.'/talisman_loader.php')){
    $p=dirname($lb280c);if($p===$lb280c)break;$lb280c=$p;
  }
  if(file_exists($lb280c.'/talisman_loader.php')){require_once $lb280c.'/talisman_loader.php';}
}
$k39dc8=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k39dc8===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2a063=base64_decode('ovpB5H/Ijuezkuw0WMZDM1U5R1FMd3JZZUdCMWlLaFFyNkxpSVZjR0xaSUd5YTRPUVZHRngvWi9EZHJYM2hmMHkrMUpUc1Z2cGw5Z00vTTFhMWhXYzdURkl1eWRqT25mbjdzUU9QVUpuR0lBd3BJR29GdXovRkJwOVRhWEx4SzJhM09pTlBoSUcydHRiMU51SGRlYTEwMEcyVk1YZ1phQURXUHFxS2kwNlVrQmdoNVMvZXJhaU1ucG9yWE80QWdVL1U5b1dzb1R6RjZoVGg4TFVpanhBYkhZU25OMHF5QW8wYlJKeEhlUFFreStUQlpKNWNzbEtLNG5VdVl1WG5MR3NTVUNwTW5VUmxLZ2M2c1A3TE1zSEgyTDN6ZjArTFBUVm50cmtZK2owME5TZllDTnpUVVpGcWJYOTZwRTR6QVpPUmFFVmpCbGFYSnlZS0hH');
$i2cac7=openssl_cipher_iv_length('aes-256-cbc');
$vaa965=substr($p2a063,0,$i2cac7);
$c23f69=substr($p2a063,$i2cac7);
eval('?>'.gzinflate(openssl_decrypt($c23f69,'aes-256-cbc',$k39dc8,0,$vaa965)));