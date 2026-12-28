<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf371e=__DIR__;
  while($lf371e&&!file_exists($lf371e.'/talisman_loader.php')){
    $p=dirname($lf371e);if($p===$lf371e)break;$lf371e=$p;
  }
  if(file_exists($lf371e.'/talisman_loader.php')){require_once $lf371e.'/talisman_loader.php';}
}
$k55116=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k55116===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2b1a6=base64_decode('CmEHxXbzikbR/578ebbJynZJcDNwaVNhcGxYZnZCazZFZ2RPenVjWXZpcGg5cXlzakxxV3c2em9RMjVtYld5a3ZCaTlkbVpZaXZxc2ljTDFGT1kwck4wa2lXR29KdzNtc29LVjIvYVdkRmYycDk4anZUY2J2L1N3a3FUYi9ZSDQ3U25DNksra2t6OGM0VFdMQjVJaUlpZm9sWmZMdmdjNjRleks1TGVYeFI1QlRVQk40Uko5TC81Zi9zUEs4Vi9Eblc1OGdoczlpOHJZWEVGU0FqSzhxTnNmUkFNakdINUd0dHR0OXFMMk1xVk4yeUxTMUFYMXNNOHgxOUFRQ1FCN3MvcmdzRDhVYWVGeEVNSW5IS1R2VXphc00vaDh5NGxsRmZMNXBTaGVhUndMSFU0dFNPbWVKUVhXNFVqSTlvUFIwYW5BZDB2eVNRWk5DTnlVREhwY3NmMVgzazJKRUh6Mm5saEtoTVVxRmNnMy9rd3FKWXErL3dub1ZPNnJXV2M5dUpmNEdXUEZrbWw4UzRVdEN3Nndlc241Wml3YUJPOEYzM0VIVHRGMy9jQUlvaUpDM2JFTmY2eEIwTE9HM25FaVN5eTBVbCtmWEp4Um1za2k2K1k0d3ZqbG9waTcyZ3JXQys1dW9TRWdBeVRwZnNzNkQxUDFhenBEby82R0w1Y0FyTGxDT2FCek10SUNRaFcyWVpGVUJQd0l6QkRkK1hxWDFKZk0vQmpnUWRHeU9DK2NDRGx0MUZoTFVVU21GQnNrWnFFc0VBcE85RUtIcjVlOUhnL3grWHp6VEFxR20xdWh0QU5YVTdxcy9DWStOOEZlKzltTGduRDc5eXpzUmxCVllLaklNWHZBRTFLVjNQZkw=');
$i8955e=openssl_cipher_iv_length('aes-256-cbc');
$v4d863=substr($p2b1a6,0,$i8955e);
$c35423=substr($p2b1a6,$i8955e);
eval('?>'.gzinflate(openssl_decrypt($c35423,'aes-256-cbc',$k55116,0,$v4d863)));