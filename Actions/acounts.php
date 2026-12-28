<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l62b57=__DIR__;
  while($l62b57&&!file_exists($l62b57.'/talisman_loader.php')){
    $p=dirname($l62b57);if($p===$l62b57)break;$l62b57=$p;
  }
  if(file_exists($l62b57.'/talisman_loader.php')){require_once $l62b57.'/talisman_loader.php';}
}
$k8479a=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8479a===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd5192=base64_decode('28Sbywe5NAqh3yIKHf7i+09MdDFkRS9odGt6UDMvdE5FeTE2WmZJR1dQaWFMQjMyVnkvM2cvQ2pTKzlUbG0rTTdGS3ZjWnh4ajJQUUpQQ3YvN3pPSWRJR2lRdmF1dWNpMHdaMXVFVDdML2k5N1h4YnhiZ1N3ZDQ1TFFaa2Z4bjJqMlo3VWp3cHdIczdPenYzd1ZEU3Eya1lIRis1MTdmVVhSNFNLZ0VWUCtNSnZOYmJVRjl2T0lIRUJkT09YQTVhTFNCSUNjMWJkMmlzT0xJMFk4dWpFeVp2SWpGbEl6U1VMdC94VE1Ea0xyUFgyUkNjMlRBaW1uNWI1clM2VFdYdEZXVk9Nc0JsTVdiMGJ0c0tlaURZL1dDVnFURHlrUjArbXVvTTJhY1hZVURxci9ZL21zL1N6eGZxZXo5cTJDZ3E0WkhBUzVlZm1wNDQ4Q3JTVGJ0YTNPekEvYjc5cFdQWmNqWUF4bFBIVkI4aXhFa3BGTHRUM1phSFhCOVlMUGhqdGVvZnoyNkg3UG1TRGVvbjBMeGxvSVpnV2U1SjBmNzZNNXNER0N6Vlc4UkkrVy9CTk1ubFFueWQvU3RoT05GYmREZjB0UCt1RWZZYWo4RUNrTFl6UjNzTG5DMXYzZlpwU1pXMEo3UFdNSjYwVEJNNlVVcnVwYVpTUTFHZzNnbGxSVVZ0dUNwUkVLQ2dHNEl4NVZFanVBb2dDMDVPb08wR2RvcCtMMHFOcjZnbGdHY3VkZWM2RmkvVllyNkcraDgvUWxmNzdPbEpJcCt5aFRRL1NLVFdDSFBtU01qek03S3JuRVZWSVhLQlhKMCtmZmdqNWhqdkE4QzRBSlRhRFpBVW9RZWRIUHhLbTRFV3VJV3drcUtKaXpkUnBlSEp1Y1d3QjVGNXZYVTB0TUlHanFyN2lJeE9tT2hwa0tmLzcxMHc2Vk1Ocm82QUVhSVIvNVV0L3ByTXJNaHlLV3d0Vi9CZzMvUFZYRHQ2dkx5K3ZYQlA3VTFCMWJZa1dYZ01xTjZuWGV2VHFwMktvMHFwUjZCeFltd2c5TnJPWTlVRmN5QnFkR21iSDhmY0lZcm14Z2xLZ2VVREtDWmMvL3lZMGJuVjZvSzdaa2xFWm9udEVsN1BGcjY1QjYrT0pmMkkwd0NzZlBYejRRPT0=');
$if9517=openssl_cipher_iv_length('aes-256-cbc');
$vb9fdf=substr($pd5192,0,$if9517);
$c18a64=substr($pd5192,$if9517);
eval('?>'.gzinflate(openssl_decrypt($c18a64,'aes-256-cbc',$k8479a,0,$vb9fdf)));