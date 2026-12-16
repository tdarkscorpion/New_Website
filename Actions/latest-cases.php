<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf4aaf=__DIR__;
  while($lf4aaf&&!file_exists($lf4aaf.'/talisman_loader.php')){
    $p=dirname($lf4aaf);if($p===$lf4aaf)break;$lf4aaf=$p;
  }
  if(file_exists($lf4aaf.'/talisman_loader.php')){require_once $lf4aaf.'/talisman_loader.php';}
}
$kf1719=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf1719===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pbfaad=base64_decode('VA2tBgeY9iDfpI4SqoEGBnR3TXJSdmYxbnVycjdibjIzTENxcURuNzNXczNwaEIveHo3SFQxSTEyUDh5YmF6bkVtMTVBRUZ1c1dnUEFEeC9XU2R3cldhcmRKcTVmRUNGT3AzSE9NL0w4WnlCd29iZzFvS3dNR0RoVnF6UnZjZzBEWlRXazVpUlRuWWw5bFpIMGFJaDNDZ2lUOXU3OTVnbXBrSExkejVhd2EveU1haVdxYlVWTDErSjJCSUh1bGxUUWVBK1dmU0xxQ0dkWVlwOTlLL0FrNjA0c1VXczEzdWVwdjk1VGNNNFR1RlUzOGowM1BxWHBoTFBtbm0yWFpjTDFuTHBZd0pwbnMxeGdQT0hoQk9KUE1MQndMbFpCM05MVUswY1dYcmY1MWZFOHhXMXZKSyt0eEh6VFRxOVg3b1hEcVlwMC8vTEdxSVV6aFBhRmlRbmxraHJNbVY4ZzN4STNyV0FCQkp3VnE3M3IrbVdISFJzRnAzaHBXZDMwZ2pYdzlraEYxZTFFamJhWE0zUnAvb2tmZGZlN0M3dU0yYmlIWE50cUlmYUsxeU1IRHhPVllpTHdSRHUyT2tsUzV2VkZYSDR6ZTljWjBzMVd0cmNCQWl4MjVVWWJxWUlCckxKUnlSNFNVTDM5emNOTmp0VnoxbDJhMnE2N09zamRxQXgwY3FYNk1iRWh1KzNKVHhoKzZIMm1LYzdpL0tVR2h6cm41aWlSNUZPaDF1Ly9DRkNWd3dCa2tMbTdhcHI3QlJQUGJab2d4NkpLNWdlYlJncXdqZy8zT3ZOaXN1UUNLZDY2RlNMVXk3TTExckhDdXdIMzA5cUFOSWE2Y3pEK2ZGYlJ0RzFvZmlFUXIrbUdLcTlYTmpoSWp2RDlBTlJkV1ltOG9yenBRPT0=');
$ia25ba=openssl_cipher_iv_length('aes-256-cbc');
$ve091b=substr($pbfaad,0,$ia25ba);
$c14edc=substr($pbfaad,$ia25ba);
eval('?>'.gzinflate(openssl_decrypt($c14edc,'aes-256-cbc',$kf1719,0,$ve091b)));