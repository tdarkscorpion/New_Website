<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l01b2f=__DIR__;
  while($l01b2f&&!file_exists($l01b2f.'/talisman_loader.php')){
    $p=dirname($l01b2f);if($p===$l01b2f)break;$l01b2f=$p;
  }
  if(file_exists($l01b2f.'/talisman_loader.php')){require_once $l01b2f.'/talisman_loader.php';}
}
$k5587f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k5587f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pdf596=base64_decode('BCBQmP2sduEcWBDCVfqLSEY1a1BjMldtZ1NmWWhWMkxUOW05YnJzM25MS1FoVTJjQ1ZPR2NiSFRqSWpHUmFYTWYvZlZJUnFqVWhmN0MvUUlMN1RzNWFJQ1NQQ0V6dXBiODN1V0QxUDFSOVpsNG5vQWFPdkJ4K1RGMUNGbnVYaXlvb3JaSDJGSWZiL3V5dEZldWFnaTEwYW52a0M1aDFhZUhmK1k4NkNpK3dtOGhWOFg0b1dDNUZrUStrZlJucFh3MXJ3Yy91Ky92bVZlNG1vdStlOUpBdUh4UWRPeG9FS0k2ZHUxWjdITmdNTEJkZlloTmVWR0pUVkNjQ3dTMTFUcjVuT3dhUnhXZW5sL1RkbFZOb3JwcTJhd2VxSk5GUmRlVDZ1SWNsRUtIQXhRdE8rVGNVVHhnU25oOHlYZ2dWdWlVdE5tM1Z0Y0FVUk1RdzF3NG9GUjJuN3VZd2NXSDBFdVBnMXh2ZHZqc0RqVUx2OEhRV3dhN3RrYjdSQWY1UzlueWE5MzFRWHFweTE1TUppSDExSmp0MVo3Q050bEZoTVJhK0tCV0hRQTJ6NEhEQm9MR2Y4L1hITURybWU1RExDaUVuaW1zeENRVERZTEhLL3lQajBZUXlEOWtnSk45ajlzZFRzTno3UEprTkRtcTgydTNDSXI5ODU1WmYxYVJNa3d2TjVOd3JoWUdHbzB6bkhCMnI1Myt5L0oyZlU0M2hYeFlKV1FiVnVVcERzRUhnUzV1Ny9YaUZHTnN5L0NybVpmcmFINkg5cC8yeHgvWVZzYjFobzg4Sk10U2dNa2FHTzZKRUJLSzhXR2RweU9rUU11MkJBdUwrL1FCNXZ6a29qN1VYK1d2L1NuNGRaK1RXOVo=');
$ibd77b=openssl_cipher_iv_length('aes-256-cbc');
$v73575=substr($pdf596,0,$ibd77b);
$cf37bd=substr($pdf596,$ibd77b);
eval('?>'.gzinflate(openssl_decrypt($cf37bd,'aes-256-cbc',$k5587f,0,$v73575)));