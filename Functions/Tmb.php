<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l277fa=__DIR__;
  while($l277fa&&!file_exists($l277fa.'/talisman_loader.php')){
    $p=dirname($l277fa);if($p===$l277fa)break;$l277fa=$p;
  }
  if(file_exists($l277fa.'/talisman_loader.php')){require_once $l277fa.'/talisman_loader.php';}
}
$k442ab=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k442ab===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p6deaa=base64_decode('a+ZEZbSwrWaeWuAs3Ciahld1L01pM0JtSTZyUUVRK0pPaHBYS3pEL2FBVlZHbE9HZE1EQStvbjRYVjZMSlhyeHJIMjdlQzh5cHB5a3RoVndZR21sSWZQUzNZUWZJamZ5TjBrSmMzZ0llWTh6b201bzdMNUhlOTBTUXc5eWp1MVU5NFdwb2FYUWpvUFMwd2xMZCs0dHZ6aWVIM1lPQmhmNEdYZVM1M25qMWNoMnpqc1JLUUNTVGJYUWp1NVdLSTkwSVBidTBrd0MvcjR0eDAyemdubUdqaERoa2pUV2FXbkNYWnN6Q0pVK1VmTWZIZ1g1WFVQRGtBckVncDVldldoSFQvVTRnMm05cE9NZERNSlJjUlB2Y2VKMVd4UUZ0WjNTcC8vZUdmUFlkWkJ2VUlCOTAvd3FMdm1TRmJaRWc3SzRoVlBKNGd1TDRISzNjZi91eWk5Z1B3cUJtaWx4M0NNZVVTWHNBVCttVG84dCtRSjlPZGZ6ZjhWTmROck83NDAva3VyQlpQVGZWcXNLRGJQVFd6WW55bjlrcjNUSUtQT2hSSGthdHlPSENGMU5kNnV0VUFWeHdkMXdGSGN1Nlhla3d2eC9rTVAyNWJ1dkxIb3I3REI2VU1qWTQxTGs4dE5Mc1RaUHU4WlU0ZGdBUXNQRXJLM09Ua25YVElHdGRIZEIzcDdFY0V2cGEzd0o4MU1jdSt6OFNnbEJkeklNQjhSUWVUaGZmQktGZ1l2bS9VU0VQOEpKbU1tSEc1Q2lmemNKbnI5elhNWlllZGU1b1QycENhYVVTamMrOUNENVNOMzViRmNZSDZIbHNOQlVjWjRLMG9ISmZOWlZ2Qis1cDU2T2NUMzR0NHZnWEcyMTFob3NRM3A0eUptaEF2VXgzcDY4Yld3Tnlqeis4bmU0OGJCbTB2VGVWNWFKZS9WU3pJSm54WGNBYjk4UGhtdyszTTU1VUJTWml1SzE3elBERjYvaS9TVGxxM212TmJyQ2ZHMjhZUlFmV05NZTdFWWpTT0M3cUZYZUF3RWpDRTNDWjRqOEZPUEtZKy9YcjliSHpCN05lNUFSVmc9PQ==');
$ib5344=openssl_cipher_iv_length('aes-256-cbc');
$veefb2=substr($p6deaa,0,$ib5344);
$c5a5e9=substr($p6deaa,$ib5344);
eval('?>'.gzinflate(openssl_decrypt($c5a5e9,'aes-256-cbc',$k442ab,0,$veefb2)));