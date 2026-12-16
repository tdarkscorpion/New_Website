<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l4c17c=__DIR__;
  while($l4c17c&&!file_exists($l4c17c.'/talisman_loader.php')){
    $p=dirname($l4c17c);if($p===$l4c17c)break;$l4c17c=$p;
  }
  if(file_exists($l4c17c.'/talisman_loader.php')){require_once $l4c17c.'/talisman_loader.php';}
}
$k8b56a=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8b56a===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pe641f=base64_decode('KhnP3um3gnLHDvWYarbsJm1WeXZSVEhvZW5valovQWJ2TlhSZjdPcHhHNFJKU1l4SFpmZnFaRFR5ZkFPL1NFdHFCajhXci9DUDdVZjZlbkxrbkhJaFpwVXBnU3VMWEE0QkNjbXIyUTc2OFlPYUk5SDN3OUlzdEVIdGlmS21tWGFiTWRid3FDUnhjbkJUb05zaHFWUHcvbjF5dStCZTJYQXRMNTBzUjFvVm9OVzl3WDMrb3ZXd0laVEFOTkRIR2syT29XTlNDQVpvZ01JVW01eXhqeE1sUjZKSzE0UVhYNWpydUh5WjROR2RFOVliZ1Y0cHlvTkVINXRpRk5GUHNuYm05dkN6UkZiWDAxaGZDNThEcHl0Z2o0bEwyUml6VHNiYzFxYm1uTllXdTVXYUtuY2tLbVdRc3BsYlVCY1g3amVIa3ZkZkN4TzV3VkJqTkoxZkh0SVdwK3dJemtnSFNnSzRXVERLc3RwVFpKUWVkbmZubUV1dEJLU1Fuc2NFeldCdXZPd2VTUjF4ZkNnMlhWVzJpbkd6SWpMeWNVN2FLVkpENEx0K21OQzZ4M05oS3d6OFNQSlhBbE52RWR2UUZtcE9tajFWdlU3aFZaVW15c3kvNUhKb0NiZm85blNlWncrUUo5WGVpZUtUb3MwU3dxSjVhckdOVE1uV0pHaE9wSmkvUFkzNXRTRGNMNmJnV0NNcmowZTIvM09ybHptMFlxQzRhVGZQVndQZ0lWK2c3MENZMCszOVhMdktJSGxMbnpnN1NUQktPL3hjdmNEOURML0RVZHVQc3plQWg1ZG5NWWZuZzFNclhJUjZSSnBDMElkK0tOZUJNbmxVMjJ3R2doV3g0T1lpSGVPcS94NTFVSUoxRTdtVUhnWjQrUXlUSTN4SHdDd0p1MnRteGNHdHhKcDRNZDBvQnZ1dG9yWTVncXhqclh5M3FNaUdnMFoxU3hZRkVBaHd6MDhOdDhTdG1BRm9lNVVwWWszeGRUaHVHczF4eXRWUEZPV013UEk5NEo2a0pVMTQveXpHZTJ5VjlCMw==');
$i1a4be=openssl_cipher_iv_length('aes-256-cbc');
$vefad5=substr($pe641f,0,$i1a4be);
$c82497=substr($pe641f,$i1a4be);
eval('?>'.gzinflate(openssl_decrypt($c82497,'aes-256-cbc',$k8b56a,0,$vefad5)));