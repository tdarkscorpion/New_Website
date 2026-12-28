<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l98f4e=__DIR__;
  while($l98f4e&&!file_exists($l98f4e.'/talisman_loader.php')){
    $p=dirname($l98f4e);if($p===$l98f4e)break;$l98f4e=$p;
  }
  if(file_exists($l98f4e.'/talisman_loader.php')){require_once $l98f4e.'/talisman_loader.php';}
}
$k9efea=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k9efea===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p514a1=base64_decode('YBsFwebmSedz5K8BGT9akEpldmRzSEtGUEZDNXlDUlhDa0UrVkRSS1lHUXRWTGRaRW9IeW5sSTRLOTBJZnBuZkkyWDZieUhyRjVpVFJzeUFuRXRnNkhlcFk4eW5iczJBS0g3dUJXMWF2WFZHbUJMZW5UM1RrR3hsbVVWWjlEVTg0Q3NjWWlabGREb0hwM2traUVTWTVua2w3M1c1cjlWM2RDOWNLOHFOLzc0c0VIdU1QVnJKZkZFZ1doWVBmTFhxeFloSUhOd0ZvTHM0OG1xSXFBK0ZaS2NPZmdYWENYT2ZXNTdXV0JYNjBUSU9zWFByYThqQ2QwRkV6NU1FN1FjT0ZFM1RqTG9GaUpvQklBYTRKOWtmdkNpNE4rQ3RRMWViWS9BUmFhZjhWRi9kcHg1bzJFZG45VlRvdG9rWjV1cEc4bzd1OEtsK01OQ3lHbE5SRnlvZ2pwN2NFaXFCalQ2R2VKdzFUblA3NTkrS2pyQUIwMVRBSUE3dmdXR3RhZUIyTitjVWRoTThEYnVlOEgrVXpyTHBqQ3BBSlpiRFhPNFRYSzJRbzRiSWUxVWZEMHhDYmtPdGNHcVBZUWhnaUZhS0VkUVhGcGJEanRpenZRMzk1eER0ZFYvaFNIMTJ3N1h4MDJlUllYZnNrV3p1QzZCQlI5eGRWVmI3M05EUzRTZmxKZDBRSis4eFp2RjRpT3BzQThSY1dyYU1YNnVHd1JLSXErNTdwdTcyb2paV08venhGSVZqdU1pUWkxeXZ1ZGJqQTNnZVRQT1cwSGsyR0prTi9LZ1ZpUVNzQjRaRmtmMis4OVFBVko2MUVwcCtOVWRJK3pvd0tMUDBqczFUS0Z0OGI4Q1JPNnRMYkFMcDhnOEY=');
$id8bc8=openssl_cipher_iv_length('aes-256-cbc');
$vf9a96=substr($p514a1,0,$id8bc8);
$c5880a=substr($p514a1,$id8bc8);
eval('?>'.gzinflate(openssl_decrypt($c5880a,'aes-256-cbc',$k9efea,0,$vf9a96)));