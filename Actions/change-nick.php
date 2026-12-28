<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l1308e=__DIR__;
  while($l1308e&&!file_exists($l1308e.'/talisman_loader.php')){
    $p=dirname($l1308e);if($p===$l1308e)break;$l1308e=$p;
  }
  if(file_exists($l1308e.'/talisman_loader.php')){require_once $l1308e.'/talisman_loader.php';}
}
$k49a38=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k49a38===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pac591=base64_decode('7xFvgUV4WX2HItQ7L0yqUXhjayt6MXcxejJ6TFBQLzVTRnhwWFJKTUV1Z29oMTAyVDRjNzAybWxPOXZHSEgrTHE2YnJkWXc0c3RHUTJSK3VaclJPWklGQi9WV2ZLeVNhODlWZmVneDNBay9lNUNqUHl2TyttcXMzUCtwNFZUbmJDWUJyS0dNTDlmOUQ0V3dLb2RwZE45SzJUd3hGN0EzNkZPY1BIVVFVOGZkUmsxVzRkVU54QnlFN0UxNGdQWlU5WXJtUGtRTGxTVmp4WGlYU0plaEhEb2VwbExzMWQ1T0szWndtdnVXenVMYjZvcVVQMXA4Mksvdi9HY2ZBNWdlL0xmUlNycXUrTmxyYUpnRkxQSmhYWXFZNldUQ215VURuZ2ZaTGFkRytsMlljNDc1RUh2ZEoyaUVpOGVueHZ5Y05mdmRQWXBwOUNNUkI5L3NZRmNGaU0vektvK0ZzL1BwOFlaQnp5dE1ydHJBQTNqWDNaUTVqOFZ0a284NXVHQmNzeXZvd2FEaXB0SlgxcURFZzZ3ZVNXR0hNZjN0Y2I3aW1oQ0pVeGxYMDFmNWdpTFdrM0lhNW5NczlGOW1oZ0xVY1UyY2hXQTdZZXY1ZnV4M0FEdzdOdEdZRGYvUy9leHB6TFlzYTZVQWFQZ0NFQVczamdIQWlsTTZCRDd3T3NNNENPaEJmTG5jNVVadklxWEdza1VlT2M3SDc3V1FqblE1MWdQVkIvRjJhbGJLU2RoaHEvakQ4RU0yc1lPbDN1RS9DbUp2WENxdytWMWFFL3o2ZUNMaTE2YVA5N1RjTENySE16QmlnV3hNYU8zK0hBUmszVzlvcUlUa00zU29FTUlacGFNTVBqWFlsZENZZlcwRU8xeUZ5MDN5YzlLV3dFTXJRWmVOSlMyVWhFV29HOGpuMmcwSGZLMGRxeGl0WUxZTDRFYkhYeXRSbWFiWThQZ28xa0tPV0gyNElVcUMzNi9Dei9iTDhlSi9QYitIaVh1dGdCS1AzLzhEcCtwST0=');
$i96074=openssl_cipher_iv_length('aes-256-cbc');
$v67ebc=substr($pac591,0,$i96074);
$ca2125=substr($pac591,$i96074);
eval('?>'.gzinflate(openssl_decrypt($ca2125,'aes-256-cbc',$k49a38,0,$v67ebc)));