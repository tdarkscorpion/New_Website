<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l8d9ba=__DIR__;
  while($l8d9ba&&!file_exists($l8d9ba.'/talisman_loader.php')){
    $p=dirname($l8d9ba);if($p===$l8d9ba)break;$l8d9ba=$p;
  }
  if(file_exists($l8d9ba.'/talisman_loader.php')){require_once $l8d9ba.'/talisman_loader.php';}
}
$kfaad4=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kfaad4===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p45fc2=base64_decode('ZJVlkB6jERGiM7eSccuxWkxsZlVvanZocGFWejVwMHhMS1EweklpQVBVNVg4NTVRdWsxVUxZejByMS9YazMzQU10cGlHNWRuKzN2YmZ0Njk1R2RLVC9Zd3d2SUtLcmJvNFZydGczWEdhRnBVVUVJMVBwZlRzcmJ5NGtrdmsxcVg3SlVDeHhWd2IxTkpLa2RqVkpnSDB0SUFib1lOZzVyM2dXUWM3blZ6b1hSK0tvN05ZNG9GTWExM00rZCtma0F3S2Q1ZzU3dFJsbEV4bVpkWmNhTEFWbEZLWGQwYUQrQnh5WjMxTG1nYnZUQkZ0V2x0Nk9jZ2I0dXp3aDJBR1owWkFoMXpEZGVWNEhHUzFPZk5NYi84ZEExZ1ZWYTB5QzV6bGtsbFhmeHQ4Y1pta0FITFdsanVaMmIzOTQ2OTVlN1BUSU0xWVk0cXBZazVxa2pOeEdXK1k5K3pZSFNsOEkrN0ZmU3dSOUJnV0c5akVSc3hGNWJSUGVrR1JieHRxTXFyN012cWQraFlpandYeXVTMVFQbStmUHJDOWhTMUM5dFBKVWpGeFZaQlExMGRZVHZVTzdZQVcwK3MyMnNQRmY1T1lYaTQzTjJQbG1LakVXVHlwUy9ULzZGeDVKZGp1eGNPTnRjdzNLMkZ2dERETXhxQ253QnJ5UVREa1o3Q0x2NEhTcGp3WDl5NmdXdzR3M0Ircld6MlV2QWludm8yZlZHY2wzbE5tVFRmR1RGTmZNd0x4akltTTU1Rlg1Z3NraXRUR3dJZGhhMVl2amVwTElPM1pxZWZYcU4wdlc1WUNEZ1VCbFN2clhSQ0w2WkhMbE9aU3B2RW9ROXFGZ3ZGMkxUbzQ0WUZKa1hHb0NXQkRTZTErbGw1TjVvdGR4bVVKc0l2V3J1d1FqWmNlTlhXdUp0S0NZVXNqWmtZcGV4Zno4NTYwRk9rNlp6YmpKYzFhMnY4TC9PbGdVNmhpRXFSWTFXZWFEWFFaejF5YzVJVFlMYmI4MkZCbXl0MEtqekUzczRzRUd3WEQvQ2V0bm1yamx6cy9hSXA3cDhYMmtPNEVhbEtFdjJNN1d6Ri9OK3RzMEVBcGhmVWRUNjVuc3p3eFdYZzVFUTZrYk5US1RtN0NKWlEvMTZiM2I2QUtQemZ3MXFwWkJpOGVRPT0=');
$i24e8c=openssl_cipher_iv_length('aes-256-cbc');
$vd90d6=substr($p45fc2,0,$i24e8c);
$cc56b8=substr($p45fc2,$i24e8c);
eval('?>'.gzinflate(openssl_decrypt($cc56b8,'aes-256-cbc',$kfaad4,0,$vd90d6)));