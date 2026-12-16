<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf3ad0=__DIR__;
  while($lf3ad0&&!file_exists($lf3ad0.'/talisman_loader.php')){
    $p=dirname($lf3ad0);if($p===$lf3ad0)break;$lf3ad0=$p;
  }
  if(file_exists($lf3ad0.'/talisman_loader.php')){require_once $lf3ad0.'/talisman_loader.php';}
}
$k191ef=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k191ef===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4810f=base64_decode('ZupjbSn4w28/RmVVOAYWGzRpSE1hTWRQbVVHT3dqNGgvQ0tVOTFnSUk2a0x1djNiZjYrY2E3cVU3cFpmTURQY284RGNvL1VucnlEZFNzUDRtWEs4cFExalloU3VsY3NRaU03TWFId0hrMzJocE9BaHEyWkJucExZM2R3L2pDeVlpSlJqbXZpbmpmM1llVXg3TkdVbkVuMFJua21vL2VTbzU0allLZndIY2VOZ0llWWRXeUl4MGlSMjNuZDhLYmpwQkxiNmJGRUxXbFhqR0o3UmxJOWdKWS95OFpDb09HY1RjenoxdTErL3RBS0l6RFN2K09aYytzSmJ5Y2crbmo1b0pVWDVWSVphU0JyVWtRMWtxWWFqM05MU05xZTZJKzB5RWFnNDcrVXRmMndHTm1RUEF6NVNtcEdiUjYreFM2U05OaTlLcEI2Tk5Rckg3NksyYm9McHhNQVdrSWwxV2orRWJHLzZ2aEM4eGdDdHVIRVhaR0FDR0dqM2ZVMWNySUx5RDNhS1FxSWlsQUU5dXVGSk56TGx5THpGTDFQK0hBam5mczU0OUpNR1dyb0V2VmlJb1dBYVpRQ3FrZkdlL1FMOUZmSmtOOUhOQTlCL01GSFUzcjRQNkp1KzJSMERXYU91a1VDNzBDb0hBM0F3blg2NnFPekxsM1dPQ2gyN1ZzbEhsd0dla080RE1BRlRvMHBTUHhiRmcwSGswWllLVFRUdEUxVkpVcVRHN29JK0FZbjVzOUNXYVJwRlIzeE1oWklreHVIRnY0Z3h2bk5JbXZZejdGbTRKRmJHZDFvT2czR2JMT0NWZEE9PQ==');
$icf54a=openssl_cipher_iv_length('aes-256-cbc');
$v367c8=substr($p4810f,0,$icf54a);
$c8ce8d=substr($p4810f,$icf54a);
eval('?>'.gzinflate(openssl_decrypt($c8ce8d,'aes-256-cbc',$k191ef,0,$v367c8)));