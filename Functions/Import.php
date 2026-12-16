<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l72dc9=__DIR__;
  while($l72dc9&&!file_exists($l72dc9.'/talisman_loader.php')){
    $p=dirname($l72dc9);if($p===$l72dc9)break;$l72dc9=$p;
  }
  if(file_exists($l72dc9.'/talisman_loader.php')){require_once $l72dc9.'/talisman_loader.php';}
}
$k2f6f4=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2f6f4===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$peca68=base64_decode('ougTc7ec2eVC+CTPNnGlV3h0S2JaK3lsK0RHWVNPcFlMbm54SmVleDV1eS93Z0tJWWp1NEJJbGxYWkZzckdxSzd5eXhqUlpmd3hqZ0p2UGVnNERGVHljUDVRc1pyOGlaQk5xbWNLUnl6ZGdRQlFzZVZFMkF4MXdTQXBhYnZjeUFHblBZcnFQL2N0OFFGY1VGUFlLanVZTW9XeU9xMVJqQ2xjRDF3U0orZTVOREJCVXFyb0Q2QzNOdmVxL2hnQno2N1J4K3pBdFRYU0xxaVdUZVdEYTZQSCt4SWFZZmZDRVFHc280UzNiZ01rd0MrOG9ZT0lHbEF5ZHlhSVhwSGhvZkRsODJhTHBiaDJnNUx6Q3I3eHZucjVnNHhxcHh5YXdCOStSbkMxVEZSemRsckQ1akJHcE5aSWpqREoxcUpWay9pWlZJTHcrd2JidGxvTU1RLy9Pb1lHRlkzZEFxU3pVemxNazBSRWpsUWwxbnhTWW00VEVQZFdSNE1zaGh4dU0vQTBMQ3BTOExhWWtOeTVqV2VZVnV2U3hEeUg0bmpIQm43YmRtL1pVSytzc2VRTG9MWWVuK281cUZWT0Rzc1VBbnBvTTVnbUU2d2pKRVFLY05FNS8rV1hiNE1MNDBzcUpzTHlSc0RzM3ZBbkdHMks1Y1l4SjE4cHFQOXVrejhIU1JVME4rR1NadlJ3VjRTekNn');
$ie83c7=openssl_cipher_iv_length('aes-256-cbc');
$v07e9d=substr($peca68,0,$ie83c7);
$ca40cd=substr($peca68,$ie83c7);
eval('?>'.gzinflate(openssl_decrypt($ca40cd,'aes-256-cbc',$k2f6f4,0,$v07e9d)));