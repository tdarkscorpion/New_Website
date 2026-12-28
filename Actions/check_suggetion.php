<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l5b16d=__DIR__;
  while($l5b16d&&!file_exists($l5b16d.'/talisman_loader.php')){
    $p=dirname($l5b16d);if($p===$l5b16d)break;$l5b16d=$p;
  }
  if(file_exists($l5b16d.'/talisman_loader.php')){require_once $l5b16d.'/talisman_loader.php';}
}
$ked84c=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ked84c===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p97bec=base64_decode('b2NzfG0dZXzD5KzhvkwHuEVBZ3EyVzVGQnZEaXF4Mmowb0pLdTlFS0txaCtnSS91b2dVeVU0MC9jMlRSckxJcm50M0pXcUFCMXRZQ3BsTGJLWUFtKzNCMnF5NDhFYkhMZTBTRXdDOFF0anBMZDd6dmdyMEVKeUxlNWpsWE1qZ1pqa05nTUhxcGVrSWxWMStHVE5NZEkwQ0p6cnJFQWdPeXVDWnJvc2VlbHl2VjN5dlpuYjJwclErUFJyemI5K0J0V2UrbGU0QjFCMm8rcDhkem5XVFdrRDJHUFEwVnd1M1podFpaeUJMNGdWbjM5czJnSkV4SzVJbmIzN3o0cnFaNlFkQUc1bGFkTEFzNHJ3V0w5NWRqNVJqeWVFbEIybCtyQS9hSXU5OG5JeTVUQjlxOEtWakZsSVA5QjQ5WVRTQmZiU1NTcitsSUd4elN2aG5kZy8wakFqSTFWRm9vWFZjZnZiVUt0ak9FbitJTEpQTDM1QzErZHdSSm1lZjE2QXBRYUp6bzRCaUFKL2dVeXZFclg4OVdpamVEWGJNa3oycmp1WUVVaExrajFQVzk5Y016NWlOUHhmSDRWN1ZKMEJqRWgxRHVKWFc0Y3NudFhLbWtKN2JabWtzNVZLUUtBZTAwWGpJTmJZRXg2bEtzRkhzU0NwT2RvRzI2WTVuUWk5Sm5rM1NuUVdMUDlsN0tVcHNjb1RWeDdtbWJ1V3h4bXlvRkNuK0FHQTVCR3R0Sm45V1cxL3ErWkwwUE9mY3hnTjRWRlhOb2lmajFBQ0J4NEx6N3JEYmV5dWpRQmVwaUQyRm5QY2VuZVl2R3lYSEtQQi9LdUp5c2F2cDNRSkRIMk9tK2FDRlE0dEZqemtobDdWdFI=');
$i8a22a=openssl_cipher_iv_length('aes-256-cbc');
$v3d1e7=substr($p97bec,0,$i8a22a);
$cad0cc=substr($p97bec,$i8a22a);
eval('?>'.gzinflate(openssl_decrypt($cad0cc,'aes-256-cbc',$ked84c,0,$v3d1e7)));