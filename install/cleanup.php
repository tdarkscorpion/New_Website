<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l77453=__DIR__;
  while($l77453&&!file_exists($l77453.'/talisman_loader.php')){
    $p=dirname($l77453);if($p===$l77453)break;$l77453=$p;
  }
  if(file_exists($l77453.'/talisman_loader.php')){require_once $l77453.'/talisman_loader.php';}
}
$kf5720=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf5720===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p58808=base64_decode('ZufpCiIeucctYTJtDjM3/WdiNloxbXJqWmxMckVSd2c3NmVrNmxZcFNIUmJiREVMZC9FVU9FK3UxYlg2YUtrS3pTR1BjWmw2YkdsVS9UVmNlSTI2NmpmQ0s5OUtjamlxTnZLLy8ybmk0ZWxiNmRDWVJVQWhRNW5zTDJ2bXd4Szc2dmNpTkdxeW9nSGVDL0lZeTloWWo2OTZxVEFsNTc3SytrUm5IUUJMVlNMelpTOHU0dXVub0ExTm4zNlNxL1lRMUUzczA0bEFkTmJZakU0cmZLTFpSRVhwZUFBRVcrMWhRZ3NrQTc0QzJUYklBLzloM1FaYUt2Y0Q4blhCeWlVdWszeGJjR3lDQXkvb0NBU3hHeG83a2c5SENhZUZsdmRFTmNRUk05UDFXNnV5S1BiQmo1OXhST2s0OGZROHQ1Vk1DOUY5WEZBM2hvZUtsM01xUERoZjZsejlta25aeVBkUlFOeVdCeXU3WDV2czEzU3hnWXZCanF2cFJqL2lwd0JHQ1FMYTA3bkZOWDRPNlppejJwa201OXlvU3ZETHJCMkZqTWF5YXpvM1BQTFY1c0NpSUN1ckM0SlpTZEdwcXRiUkM2aStBSXZxRnFBZ1l5akQrZlVsK1BnU0dQaGxIZUd0d25PdDYrdFRvSnpVd0xQakRvMm9nR3RvcUtDMzhYbTB4YzhQd1hINVdkeEdlOXN2YTBJak5LTk1TeXBJTXRJQzc2U0pHSVN0eDNMS3VOQ3ZLMGk3S0c4dXdtU3dBK1R2WE01SUxuQ1VRY3JlRWUvd1I5NFY4MEt5MG0yUG9ua2FFaWVGUUkrdFF4SURlS2ZxdE9QclY5bWtJN3ErSS9meVRpZUJ5NTJTUHFtNUxORUdxNGdaK0NXY0MvRi9SZnFXelNONDRTY1N6VTlyRDl3TzhNdjZsSUpNWXFsVGczalp2cUhXNWxPNFZtM1kxelpuMi8xOVBYOGRNckMzRnlHOE5OVGdzak5HYVVlQVk3MzlPQThta0h5bm5ocW1DN20vQW1qb05aTmNuZnVkVzhKRQ==');
$i14b0a=openssl_cipher_iv_length('aes-256-cbc');
$v9e4a2=substr($p58808,0,$i14b0a);
$c079cb=substr($p58808,$i14b0a);
eval('?>'.gzinflate(openssl_decrypt($c079cb,'aes-256-cbc',$kf5720,0,$v9e4a2)));