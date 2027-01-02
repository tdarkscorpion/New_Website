<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb5cfc=__DIR__;
  while($lb5cfc&&!file_exists($lb5cfc.'/talisman_loader.php')){
    $p=dirname($lb5cfc);if($p===$lb5cfc)break;$lb5cfc=$p;
  }
  if(file_exists($lb5cfc.'/talisman_loader.php')){require_once $lb5cfc.'/talisman_loader.php';}
}
$k6598b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k6598b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pa198e=base64_decode('3h3t3DwEKskbpLAQs8kNLnM4ZDlsYnUwTXZiUThmQTMyaGtYRWhVY3VxNURHY2QwRkJLWFdPOE9wRjlSZkxFUGptK09JNnE4ZjZFZW9vaHNFNHlCVkNYZUluK0RHK0FJYjQyMXFKZ3J3cXhBZkg2eDh0Y3FxR1BDcWNtMmpTYytiVzhMeXpOTUNUWmpPcTd1WjByZjRIZ2dQTVNoMzR1cVc4bjZEbVVFd1N6ckFXaDJ0MUZuNDg4bkJna2dzRkVHa0dsM2VuTXc3OXdvbGVFQ0dVVEZjQmNGbFUxOE14b3ZvSTA3UENocWJPRjQ4NVgwckhjSnExK0EwbHltelI4NHMrSCtpV1dmSzd3Z2xWSnRzM0lOYkNtcGM4N3hJZHdqSjdkZ2hhaW1JOHNlYXBhRVE3U2hWZEhUZExZYSs0Q0tqakZua3lENkpnUUV2aG5uRXBqdkFKT3AySlFMUjhiSHViNS9WaUdSQ0o0NHJMeGtITXRsZE5Bdm1kR21BUnpqRkMwTmZHL3FJemJhZGNvOWNlYkZHemNhVlRFWUFDWEVvSWpqTTl5VWpudEE1eVFPd2VYU1M1Yjg0dDkweE1mZU4zWE1rdUNtaEY5Zm40K0xOVEpsUU5ibXNGclU1SWtOM3Q3YWhhbHVCZlBMUHN3S0d5TzROeHBuRlJSb0Z1QkNGdGxISGZPVlE4T3BSdjhKZUFFSXpNUVl6b3Fad21CUXRFbGZ1N21XUXFCK0hCSE9hMmxVVUgySEtuZE9PYUFhRHJxZ25uTlM0ZXJOcEFkL0xKYy9GWklYeVlucVdXMm14RmJxc092WmJqT1JGK2dxKzVVM2d0RlVwUTJ4aU91ZlpaMS84T1ZyeUljRC9GRkZjbzVya0hXM25XMjR4K3huSVVVdkZKclozWldZNWdWOVNnRTF3bTEwVWx5dmJiVVFQdWJxZDFjdDRaN3RSMVh0TW9nOVdBcldBOVlsdnF6R2d4THlmTWZPWmsydThuMEVBU2ZoSER3aFJWaz0=');
$ib925f=openssl_cipher_iv_length('aes-256-cbc');
$v736f6=substr($pa198e,0,$ib925f);
$c2d51d=substr($pa198e,$ib925f);
eval('?>'.gzinflate(openssl_decrypt($c2d51d,'aes-256-cbc',$k6598b,0,$v736f6)));