<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc880c=__DIR__;
  while($lc880c&&!file_exists($lc880c.'/talisman_loader.php')){
    $p=dirname($lc880c);if($p===$lc880c)break;$lc880c=$p;
  }
  if(file_exists($lc880c.'/talisman_loader.php')){require_once $lc880c.'/talisman_loader.php';}
}
$kf615d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf615d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p831d4=base64_decode('VCssb4KTWx44mpSrxTvOh1JUWVVXVm1BeUJoRXRtNEx4eW1TanRka1VVMTR5WWl2Z2drSXRWQzNMaVVvSmRFSGR3TVcrdFVtTFVBeHprQXFIZHVjUlIrbmlRdUE5UWpoRFBqb2NNUnVxMzNhK1hLMGNIOGVrY2tUZXlZTkw0U09Ib25XQTRvVk5uWUp0QTFxd25tL1VPcU9Ic25KM0dNcG9EZWFrTklmencxMldUZ09WaVN0dk1sSXRwZytrMkxGanJXVTdLVVdIdmtXaUF3dExJUHVLeHVoRkdURVptQUR3bllFbE13aHl4K3dEZDQyUEdIS2EzWW00aDY2aXZ1cHlVcTJBYVh1NnBESFVVVW1wbUltTHpMSVhYQ2lWWkx3czE3cEpkNlZDMXlKMTVxSEpGTlhOcXk1UWtDckZkQjlGWDBJY0VGOXdxQnpTd3Uvb3hNbTdJcUpLZDBVamFhQXBVM3B2dWJ2S1U2amJ5UWRRc1hhY2dDcWwybnNod2VEQzRFRXVQL0oxWHpRbnR5dnJySUVHQkI0WmkzMDdxWVNVdnhRMngxcGV0R3pFM2tpc1VyeVhxd01nTEw1MlVIRE9VVDAzWGszdi9CNDV3SDFTYTduNElIbm1hakJ0TUFOVWRlbnRISGpKZHhQcWd4SmJaRUlKL2dyNGc5UWFtNElJZnNmRjdZQmJocFhuQVk3Y3JzRTMzZDNXRHdQZXhHcmxnQzV2K2pTaVVJOWJmWlJOU0Y4V1duMHUrdU5WNjJmV0Mwbzh0YTZSMzhwNzNpRnROWEJDcFZGVE9BWnkwQ2dKMzRkZTlSaEdYTzRKTWZ3Y0JBY3RZbTgrcE9xWEpKYkZaOVJmWnlya0RxWmJWa0U=');
$i81c72=openssl_cipher_iv_length('aes-256-cbc');
$v03296=substr($p831d4,0,$i81c72);
$c6b619=substr($p831d4,$i81c72);
eval('?>'.gzinflate(openssl_decrypt($c6b619,'aes-256-cbc',$kf615d,0,$v03296)));