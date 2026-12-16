<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l7da53=__DIR__;
  while($l7da53&&!file_exists($l7da53.'/talisman_loader.php')){
    $p=dirname($l7da53);if($p===$l7da53)break;$l7da53=$p;
  }
  if(file_exists($l7da53.'/talisman_loader.php')){require_once $l7da53.'/talisman_loader.php';}
}
$kb2c17=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb2c17===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p24755=base64_decode('acUnul7in6V+6VjonVBydHZGLzJmL3FuY1pnN2x0Z0pZaXYvOTcwMlpPdVVteU9uVlA0NGVNMm1NNzBVck0yZUhKdWtZNk1LaFBHbVdCRHVod3Z5bHdyWER2cGxQQ2hQRGN4RUxlajhZaW5BMkZReW5sZXVwTFhobEwzUkk2dFpDU28vSjZlN28wM2ZBK2tqbno0Q2xSRTFCQnJiTFpwOTFMMGRHVWJkQldTcFhBTzBPU05ab0lMY0JMekw4YjhqaHdubm1sV0VSWkxIbm1sVWdISkFTYUIzdnFYcUw1Qk1mZTZwRlQ2TTFhZE1tcTZoS3FsbVY2aVpqWXN5enNYY0RxZEJzSG1QOFVkZ2FSNlo0UXByWENFQStyWWNCZENPRU5ZWE1CaFBzSVZwWWlRTWlRNGVpaGw5aU5JbFc2SStwYWFsYUkzNHV0RTFyaVc0WW9LZWxBRmFaK2hVNWQxNzVmc09RdWJYMGRCS3BPQytlYXgyeWtkakIyelcvd2NhNFNLNEdpNDZFSGdERGRMc3U1dXR4Ym50OVlxd2NwcW92S01Ra01kNzJmZWZ3bzFDeFRQWUNHMm93VzNxZnFCaXo0MHRIL0tEcm5iWjhFTDRWVFBLbXlHbnlzTWhxZTV5OHVYZmttSmJBVEE4dEIzTFBhNG1MYjMzVnkrWTVqMCtPV0pwa1NMUG03Y2NuelVocThtNEZrWWo2UG5lV1dnOGJTSmhjazZTTXBqclBFSkRja3orMW0zTno0d1BNN2NqS3dyL2xnU2xxUVRqaDM3RjN5NDM4dTNLWlM1elhDOFphYktkTFB4QkhNQlRIT3ZtakdnYjdOdmh1TEtJeTg5ZHU0UUNPbVFqZDJtenRTTERFcG11aENMKzROTXBWQnNHTURXUnRRPT0=');
$i5e7bb=openssl_cipher_iv_length('aes-256-cbc');
$v41003=substr($p24755,0,$i5e7bb);
$c04282=substr($p24755,$i5e7bb);
eval('?>'.gzinflate(openssl_decrypt($c04282,'aes-256-cbc',$kb2c17,0,$v41003)));