<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l9df06=__DIR__;
  while($l9df06&&!file_exists($l9df06.'/talisman_loader.php')){
    $p=dirname($l9df06);if($p===$l9df06)break;$l9df06=$p;
  }
  if(file_exists($l9df06.'/talisman_loader.php')){require_once $l9df06.'/talisman_loader.php';}
}
$kd2f50=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kd2f50===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9c20b=base64_decode('mKUcDT6r0XI1/i8WIuZnHnRUM2ZQOEl6WXRYT2V2VGNGbDRFRlFZdGNONlYzaldMREhTVzZwVU1ZWDhxM3VRWEl3MWZWV3AxbjdNR25HQUNaTFJhaG5UZ2pRZ1NhSklUdlovdHRmMlJ0MWxPdUNDTHpacXdPVkpxWGp4SE10STRPL0tQaE1ici9xZjNON1h1ZFhEelc0Q1ZtNmJrdWNNdGRZbmJ1ZEhyYU9DeWdMckI3R0QrWSt1bGUxSlBOUWw1ZjV0N3pvMmZlaDNXUzVIR3N5eCsyajVuOW9GOHE3T3Ixak5QbkZYV3lZLzhINEt3R1paMHNlRzFDalFpS0hlY0I2MFNmNGUrTkE5NUFzdU5MRFBEUFJuY3pLNURLNC9JcUFqYWRtRjhkRHU0ZzFQTzdXMmN6UXd0am1KdVZOODB4RTY1TSs4K2pPdVZCWHkxangyaWlwTDZzUmhOTFNQdzlwL0V1bW5JZTBNaTlhcW03WG1QdHJaSzRsTnY1c0EzVFkzODMyMXZhaTJ1b3U1OWhiQW0yOEYyVVFwR1NlaVU0VWxjRGt3M3ZkZXlzdm9DeWNpRzllaGlHemJHRTFsd2N2Y1lQcmkvMXVsV1pUZ1BmVXB3QUJKTExUWTdxdU9INDZVUFRDMzJITk9UVHE5NUFuaXZEL2hUNXV6eFc0VmhEZlp3R3FqQVFJelRGbUdpMEMvQnMxb3JTM1JnYWp6emNpdFd6ZDNtWmRCSCtQUXRNS1VEeHh5K1l2WjIrMXlHTG1CVUFzS1VBd2xCZkF5KzcrRmk5MkU5QUV4SWRwdnVnMWFkdFBhNmVOaHFxMVFFRmE2eUVPNnNqQWRMTUU1bTczY3VQYWh3UGE3NG81ZSs=');
$if004b=openssl_cipher_iv_length('aes-256-cbc');
$v2042d=substr($p9c20b,0,$if004b);
$c3ef8e=substr($p9c20b,$if004b);
eval('?>'.gzinflate(openssl_decrypt($c3ef8e,'aes-256-cbc',$kd2f50,0,$v2042d)));