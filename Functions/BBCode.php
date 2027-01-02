<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l84af7=__DIR__;
  while($l84af7&&!file_exists($l84af7.'/talisman_loader.php')){
    $p=dirname($l84af7);if($p===$l84af7)break;$l84af7=$p;
  }
  if(file_exists($l84af7.'/talisman_loader.php')){require_once $l84af7.'/talisman_loader.php';}
}
$k963f9=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k963f9===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pa68f4=base64_decode('NzYvHSXIiESIqsmdDjd6Zlg3R1gvUlNyUHp3N211WnNhMkxPVjBPQ0pEVW9JMDlSdDM2VkduSlFyWmFLTmpobjZTWS84LysxR2pLaDR5OFNzc0psTnZiUnRBRlpqcWVwcFdFK1p0T0VWRERjck1XNXlDRnZzZGhxdkRIcitnSmJzTFhJcTB5MGhyR1BFWmRKcGJGaUpZK205TWpsaUs3VlpvN2tET2hUdGZXbE5iUmNrNUlwRVdOWW5aL1ZTc08wMGtLNklxbkFiQzBlTWw4S1JuOG9RVzhpM3NSUnFTakZkWDRhc0Y3aDgyM1VSb2hsVjZDcjZvVW5VTUY2cktEZ0ZOYytZWlhLS3U3eEhIcmJKTVk3THBxcVRwYWFoQ2x5QjlEMFg2eldrd3lQNm5LRHFvWnAyVm9ldGdaTm0ydjFVeFlWMVFKMU9zZi9OZ2Yr');
$iee313=openssl_cipher_iv_length('aes-256-cbc');
$v682fa=substr($pa68f4,0,$iee313);
$c5419c=substr($pa68f4,$iee313);
eval('?>'.gzinflate(openssl_decrypt($c5419c,'aes-256-cbc',$k963f9,0,$v682fa)));