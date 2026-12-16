<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lda83e=__DIR__;
  while($lda83e&&!file_exists($lda83e.'/talisman_loader.php')){
    $p=dirname($lda83e);if($p===$lda83e)break;$lda83e=$p;
  }
  if(file_exists($lda83e.'/talisman_loader.php')){require_once $lda83e.'/talisman_loader.php';}
}
$k209a1=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k209a1===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p42880=base64_decode('fGCronIs+ifuUQ64XT9+0HBxNk0vVHF6R3NIcUpneTFwd2RpY0JSeTJXZzhNMVRNS01uL0FOb0ZVQndvVnRnb2ZYKzFrQ0R4UC9GbWxiY2lEVzZBb2E1dUx3REU2cnVBOHhOVjRZOVloNUkrN0ltNG1GSmlsUTRVRGdicHJjQnJMV2xOWTgxQWx1WFNtVzdhM29uKzRTZDVUSWdKbGExYnNrT3hJMjA2Q1lnRFhyTW0rNDJuYlhPSUtuRDJ1YjJPYmtqQVhZVm8zNHFnQ1kvZXg0S3JLUk9ibFcySmloeVliZWI2a1JibDJEdzQ3RGdXbE94eFlIakxLdFNwS00yOWJYbHJDU3Y4RGdHNlZEdTNjTm4zUWNJZTB1YTZYUk1uOGw1RnBjK0NFMDBoczZaNkVoZHQxM3dkSThyL01RL21vNnJkZ2R4SGZMSzBrcnNhV20rQWRTeUZ0ZFZqd05ScFRNRFBLMk5xSUJqbVpRdlB5clU4OThDNW9hN2RXclZPQnJHNzhjTGVLUzZBNENYZytKNUlKeEJoUlY4QlliaDBkY1dBVmtXVXpRb0VvRXpBS2tQWTVsUE12N2p0QzJuT3dGWDBXWDRxV0w2L3ZWZXFEblNPNVV6ZGMyVWp0TExkaHdnMXJYejZFU0ViM01BYTFWblZiajdnRmp0Y3JsQndveHFpczhKWDQ0T2hyOU5vL0kzR2NGU250MVhGcFp0MGZOUUl5d2hydkRqWGUwdC8zanROaEZ0UHQwdVpyVUVFMTljWU9qWlZRcnoraW9QaTAwUW9kT2JFT2xpTWNOemNzcmZBcllPNXpVZFo4NGNLZzZIQjNmaW1SYXRKcGdGNFpsVVhMWFR5OENZUG80M1pmTkl6OWhZOWpDZHJDeDlPS3cwZHE2cjdjenM1eDNXWGdaN3hLN21BeG1DZjVrZjBaeENKTWY1TkZVUDVWMU5OeW1wQ2puU3dPS3BSRzZ3a1Q5VFJ2THNwSG9ES0RZelVxYUtaV0szYWlOMjFsaFhqSnNyMTZZeEJNcy9qVHdYRg==');
$i1f68d=openssl_cipher_iv_length('aes-256-cbc');
$v83d98=substr($p42880,0,$i1f68d);
$c3111c=substr($p42880,$i1f68d);
eval('?>'.gzinflate(openssl_decrypt($c3111c,'aes-256-cbc',$k209a1,0,$v83d98)));