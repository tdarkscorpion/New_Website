<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $la81c0=__DIR__;
  while($la81c0&&!file_exists($la81c0.'/talisman_loader.php')){
    $p=dirname($la81c0);if($p===$la81c0)break;$la81c0=$p;
  }
  if(file_exists($la81c0.'/talisman_loader.php')){require_once $la81c0.'/talisman_loader.php';}
}
$k702f0=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k702f0===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pcd17c=base64_decode('QP6g3TDyDr+dE+Xl+CpPN3NLYlJkRFFJMXovVUl3L01LOWQ5K3BPN3hpS1FNTkk4cXVmNW1UdXhzcm1DOGRMaHVURzFDZTEvRXVUSURNL2RGUkJCNmFWQ004djNhWDROZVNWeVhRNjBKWm4xbUtSOFdMSXAwUE8zMUlZbC81TUY0QkxNemlUTUlYV284WTdsSWRyOTRrbldIY3BQU3hYN0Y0UWNlenFpaVFXaW54OU5ZT1hKZk02WDk2bGVyeFZmOHczT3RKTG5vdlVqb0hqSzJMcEM4R3VMUmhOdnQ5WGYrQjI3SENDRTUzWkIySXI0bmJZUklaK2NIcTIxOHk2MmYxS2xHTkgvZk1ON0xYQ0JZclRWd00wQTZ4Tzd0YWZzelN2RXNQcnFjUFVMTUJabnFiM0RUWnJrNm00Y2lvYUhyWFlpTDZZYnhiYTRvSk5XVWhkZTI4RWlwNnJVcU8yK0lLd0w2WlJKQzZhSnljZFVyRXRrc3NvRnNlaFF4eVZCcGkyaWpPYXFCL0xVQ1dBdERiek8wTmI1VjhscEZGbUd1aVd1eittMzN3Y3MzTGJkZ0V6M1ppVHlkeHZJSVJwa2VZUmNvNHZjM0xMNm5DbzhQMXh2ZFVDVUgxYzhacDRheGVCVmFOaDJNT2JiTWZWbzZmVTNlOWlaNThvMGtXTXhxZTdTVjU0dUozcnc3N2ZQRjQrUy82MUMzY3VDQ096ZEs0T25WZzQyRHJ1UmpmYmF3ekJRbEVrcTRxeWI2bW1uRlZvb1ZWZkM0ZDB1dUREWVFObXhqRTNORVBXZ1V3YjZBUC9MMmFPV0kzL2hMc1RxMmdnbldEWWh6RGx5blArRFRUV0oySjRjTVJmSEdXVVIrMVhtVDFJV1BYWDNVeTVydThEL243bHh6RjhVN1FTeGl1UjU2WEtZaUl1dlU2MEhMT3BTbURpaUEzYndPdXMzWFpTY0MvbjJnMGdhSGNYTUpOL1dNRzNjVVVXU3gwTmIxZkRRUWxvVkdPZEJOTStjMDBtc1hMTi9BR2VTMWUrQ3RxN0JJTlU1SURLV3dISTl5MmxpdVZESmcxMWJITWwvYTJhK2t4OUdsQk91aENXbEF4N2FBZTNHcncxUkU4TWdTekJQTlBvdUdTaWs2cUpYdWcvWVhid1VvQkxxb3lFNlkwTXZ1elU0MjVlR0lKeUNWQmxYeW9zR2FHaEpkVXdZUlh1cXBubk5XTXdWTFBnU2ZmUlJrQT09');
$ie3bc9=openssl_cipher_iv_length('aes-256-cbc');
$vef483=substr($pcd17c,0,$ie3bc9);
$c9e0a3=substr($pcd17c,$ie3bc9);
eval('?>'.gzinflate(openssl_decrypt($c9e0a3,'aes-256-cbc',$k702f0,0,$vef483)));