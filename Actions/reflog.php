<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l6b839=__DIR__;
  while($l6b839&&!file_exists($l6b839.'/talisman_loader.php')){
    $p=dirname($l6b839);if($p===$l6b839)break;$l6b839=$p;
  }
  if(file_exists($l6b839.'/talisman_loader.php')){require_once $l6b839.'/talisman_loader.php';}
}
$k9dd60=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k9dd60===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p46ef6=base64_decode('PfnKKR9b+6sQHG0o0CBNnFZJbUl5Y0lSUTAySHMvbytrRkYwL3UwMzd0UFNvbFIvMWlsZnZKY1VTS1doOG1pam5LZ0IvZTJ6MFY0TXJENEUvZ2NnazhBZkduNm5TVkZwUllYeXpsT3NwN1VIQmR1dmNOcGU0RDVWL1JqYlRvbGMwMWxmaFY5TDV2YWhyUkdCamdUY0tJd0hQK0VOWm1LUndmRno2VHZCS2YrNjd5TjYzR1VZSEdnWDg5WVpzR1pqL2lZSVJHblVpK0VSTTBQV0F3djEvWTNZV0lwVzZkK3k2QmY3WEVQZUZaVGpESzZTVytER3dDYnBXYWU1UUN6Ui9qdXBhbkVJRCtrRENkSkZaUktRUTQwVVd6VmVDMmFLek9wRm92TkVRcXBBNEdUUWZES1BzWnlGeU5uSlVuSFVtekpHUVliTWxDWWpZYkd1aHhpOXl3TGJBNWJlN2R0WW1KNmFWaDdRampoalF1b3I3NXphZk55K2p6K1Qvdk1Fd1J6aHJxSStvL2F3SGFKTHFuOVF2WnVNYk5aRDJxYW9CWEUrMEJmS1pFckowWDArbXdwVUtxQmpzT1pKekZnZEJmZm54WXBlakZ2YURKR0JCZjBodkZvUlZBWWtpQ2ZlYndTdEhMV3FEUjdZdkVYdy93QWk3VThFK3FRMXlUc0o3NEpuMWIxNUxuSmZlL0E4YWQvWU5aeGg1U2c4M01RakFWbnQxeXY2THRNWlAwcnBZYUp0c3YxR1RyMU5ra1dWWTROcU4wTVZwa3pacDFlSUFhM2F0Kzh4WTU0NWdqbHV1M2h5MTdRTW9iSkRwanBETlZ0cGNsdFh3NTRrbWp2SzAwd2FIYkVzTkt0VHFsWk4=');
$i1eb48=openssl_cipher_iv_length('aes-256-cbc');
$v9e787=substr($p46ef6,0,$i1eb48);
$ca6c69=substr($p46ef6,$i1eb48);
eval('?>'.gzinflate(openssl_decrypt($ca6c69,'aes-256-cbc',$k9dd60,0,$v9e787)));