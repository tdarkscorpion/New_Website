<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l86daf=__DIR__;
  while($l86daf&&!file_exists($l86daf.'/talisman_loader.php')){
    $p=dirname($l86daf);if($p===$l86daf)break;$l86daf=$p;
  }
  if(file_exists($l86daf.'/talisman_loader.php')){require_once $l86daf.'/talisman_loader.php';}
}
$k42c31=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k42c31===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p102a6=base64_decode('E/PfVR0KzN4TTH21+x/KmEp6MjhoaFMyektjQ2FnWDhyMk1BdlFwZWVEVUg3QzRhbzBWNzZZMGlWc0JYeWVWMGk5N2p1V2cva25UaVNSYlNINmV4cVJURUxOOXhSeFRBc0laYkFiSHcxNFY4eUE5MmhtejJzOUhFeXp6K0YrT0xhMjRnUk1PMmFXNDlXeVNheVlGc0Z3Z3pLeWthSU5ERG1ENjArbU9Idk9FUXhnWlRwTHR0RGVRZG52WWdMRTBZVkppTVFPNVhWTEQrSlZOd2ZDSGZ1MVVkL3F2YnJzT0puTldzK2R5UlhsT1R6RmZoZ01SZnRmRVRjcDFBN3VrRXhhWUVIMDVXQU9xUkV3MVpaN3dUd1M0U09Ra0t1YU5UNmxSOHZWbEt0OURsMy8yOGF5eTV4a29hQ2taYUtkVDF5bW55MXhyVW0rYTBmRTRjT1RXcjVVbi85Ulh0Wm5vejFtTkxHSFM5ZUE0MXBkanhNc01pYzFoMGt6YnV2OUxCbWsrR1lGOWJVTEVWdjh3U2JGRDlpTDRGdDJtVG9qdmxaVEZZYWRkaXgvYnRYSU42Nmp2dVJNczlFOUFaNFh5Rjkrb2lsU0w3dlhNbThrenR6U0pHbVUyeTZzWUl4VHdZNkxNY0xobUVZUnhhamtmK2lrcjVOTVFYVHpPcktTQmhUQnBFUXlDaW1yZGpyWTExWnNWUFk1Rk1udWpkKzlxSXhjelEzelBDSldzR25TVUkyczFiNzhFcC9MQkFORmZnL08vRnhPaWlDYysrMWp6UnJwelZ3MENlOVJNcCt1dzR6UE0vVzJrVGxtcVNlSVNIbi9CSTlHSTZEcENSVUpjUFlPS29LaHNPQ3ZxcklqNzcxYWdWVnZQUklrSndSOHJCa3VsbWEwVVlNanhTNjVmMFNoZDlicFpNbVZxNFFRZVZLaWxPMlMrbXgvV1lycWxZUEFidWI0aGRMZ0pBK2xyN0FyRE1sZVNzYzNNZWpWUC94QkFmWXdmUEJYc2I3dnR6SmNHcHp0SFYyT3VocDdHRFpVRFBSakRmUlU1amljNjA2MzNqUjZ5QnovMnhONUNNVnVRN0VIaVZDSit6bVpUU3pNQ0hwOWVMMXRVRXdYOVVmNEJsYXlZVGJia2JrUU1SaERPaEFnPT0=');
$i46e7d=openssl_cipher_iv_length('aes-256-cbc');
$vaee82=substr($p102a6,0,$i46e7d);
$c8f907=substr($p102a6,$i46e7d);
eval('?>'.gzinflate(openssl_decrypt($c8f907,'aes-256-cbc',$k42c31,0,$vaee82)));