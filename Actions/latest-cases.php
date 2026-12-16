<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $laba57=__DIR__;
  while($laba57&&!file_exists($laba57.'/talisman_loader.php')){
    $p=dirname($laba57);if($p===$laba57)break;$laba57=$p;
  }
  if(file_exists($laba57.'/talisman_loader.php')){require_once $laba57.'/talisman_loader.php';}
}
$k2232d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2232d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p161d5=base64_decode('gLB5erIItsV9Cyelu7sDSnR2KzQrQUFWaGpFWWFRTUIzWGxaZ0dwV3Y3VDdNTFBDbG53Y1RPNnNBZlltc2JpdXpicmxEYWpiMnh2TVUrMW5UbjlhRUhnWWtFaThZTDhORGFuRE9VcnkyZDRvLzVmZ21PMDlabkFCZy8yVGxGNDE5ZGtCQXpkUnFMc1NGa2NtZlF4bzA3M0paQy9YUldjMnc0eHlDa28yaWJzQzNWaENuckF5bHJiRkV1bFBnYjRNTEFNWkEvOVdUUyt4ekpzYktvd2FRcnZJUWVFUi80UStDSm5FNWh6aXdvdlhiemFFenpQc0hBb2d2RnJKY1pKVEo5L0Z6T3M1TllpdmRjOWd3dEFYMDFJVElEZlZKdDVoQm53OCtTeU9pbUxpZ2lZcFRiSWcwTE9wa2tydmxBcUptbEkwa3dMUVhkZzVkMHFpL2JtYitWc01VaDhEMjMvbHVQM0JlNWJCV0xoT3VIdWQ2NWFSRDNnMGR2cE1tVEtUZlJXaHFKYTI2Z0ttWS9GVWNUcEI5ZU9pcHlLa201Z3k0TW1Qa01hU0VXa1J4ZlBOWlA1WHNnY1JGRkJuOHlaUUkwSnNhekpuMitXOXJsMktlc04vRFhZTEpRWVA1aHpRYnRvdkl3QkUyVllhVG9KdlFZb2VoWWt3aEo2RUplTERIT2JaWlhWRzZMd3lWVW9tWVdCbm5hOTVEV3hzQ3NPVlErVThZbWdKTGxnUDdyck5TbFJrUElWd1lIbHRKNUV2aFBMck9DRVBKaFB1NEozTzlJenF6OE5FcFdvckVHMXYyaStjeFRQbWRWQUhkaTkrWWI2L1hpb1J5eFlXc0RpRHFjbDNMVDdUd3FtaHNyVXZUNXM2ZGlhNU4rWlIxWUp6aWhIMnNBPT0=');
$if78d6=openssl_cipher_iv_length('aes-256-cbc');
$veb20b=substr($p161d5,0,$if78d6);
$c6861d=substr($p161d5,$if78d6);
eval('?>'.gzinflate(openssl_decrypt($c6861d,'aes-256-cbc',$k2232d,0,$veb20b)));