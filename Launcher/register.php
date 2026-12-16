<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l58b14=__DIR__;
  while($l58b14&&!file_exists($l58b14.'/talisman_loader.php')){
    $p=dirname($l58b14);if($p===$l58b14)break;$l58b14=$p;
  }
  if(file_exists($l58b14.'/talisman_loader.php')){require_once $l58b14.'/talisman_loader.php';}
}
$kf0eba=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf0eba===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9fc63=base64_decode('9MfHjGAw7gXM75GwHFcvtldJczVhUjNGTC9xczBBQVIvcWlOZGdOcitaM0h1VnNyLzRwYmtHaU84UUJsUnZnbnZCd2NqcTB4eWxqOEZBY3pFUFZJNUh1MU1hVWZBaUVia1Z2bk9JbUFwYWVZODVBTXZyalVpZmVVNC8yUk9WZWUzdUtBQXhOdkgzdzFySmJzYmt5NlViaHk5cm5mQVhHcUFEQnFYbzgvVmsvOUx3SkRoTTRwUjIyaEtsSTJBQ2lLTUhEUUJrNmcvdlJKSzNPRlRDc3RTZ2N0OUR3WnR3RzlRSCtlTVJIR2NWeTFMTzJlaVlUMDB0dnlYUENDYlpFQ0ttRWt5dDBFQzF6Tnp5RUdFWURtbm04alVQUUQzNWpsYVNUSnVHRzgycmxCRFRjZ1BDakZwNzVkVHZ1c0VpeFBSdFZwdERrTmRmNTJEWC84WmhJMDNuaUtyVmtwQTg2Z0NLYkhLY1h5b3l5OE13bUR4bEpkVUZySTFFRTBmQ3h0emhSVkpKc0JUdzlGaStLbFRmd0tzTDYyc3BjNk1qVGMwU2htVldxUEYyZmxnMlNXZE1Ud2RtMndjdis5RENQWmw3cEhvNlJsYzlQbEYyOW02ekVOSGs0dkxNdmlnTVdRVklQVTArMVh3akYwT2w5NzNQVndlbWFwMGREVG5EZzVoZHROV3Q5MDFkK2J3MnRhTmFGaHZFd2tpOHR1V1VsZ3d2WVRDdldXZnFvTDZxVGN0d0gxL0FpOHQzMFRqZFA0RW1YazFHOVpyTHVqa3BxaEU2U1AzOFQ1R295WXY2eFRYZW4zbS9OZjJRb29Ed1ZUVXp1eEhGS21UQXVRQUtNYUdSQUJkVU1IaXRtR3lQcGgySmVNVGJRcTduZGFMTlhKV21uaUxTdVo2WWR4REEyczVYNlJNaUc2UGJKemZEVTVlcSt1b2x1b2pMNE4weU5ET3EyOExZVk5vNmpCVko3K0UyZlRNbm96WnJRRE9iOEx5Q0l0RWVYd0VLdnRpM1JFcTJiNUNVN0ZieTRYaEkrNmZkUFo4UEQrSDQxcXVUY0Y4WldHYXllLy9iVlpqckFpVXpWRGN5Wmk1R0VKUEhXNk1iWE5DQWgvODlSaGtPM2c=');
$i28f68=openssl_cipher_iv_length('aes-256-cbc');
$v4a3ef=substr($p9fc63,0,$i28f68);
$cb3525=substr($p9fc63,$i28f68);
eval('?>'.gzinflate(openssl_decrypt($cb3525,'aes-256-cbc',$kf0eba,0,$v4a3ef)));