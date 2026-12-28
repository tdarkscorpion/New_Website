<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf2d88=__DIR__;
  while($lf2d88&&!file_exists($lf2d88.'/talisman_loader.php')){
    $p=dirname($lf2d88);if($p===$lf2d88)break;$lf2d88=$p;
  }
  if(file_exists($lf2d88.'/talisman_loader.php')){require_once $lf2d88.'/talisman_loader.php';}
}
$k597f3=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k597f3===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p7a7d7=base64_decode('FLn1R2xCrxOMiA2OOoUxxnFYUDVmazZqQTkwbnRQblVOVk9QRlErODVrbjJRcmhodkR1MEd2Zzc2Y1hhV2I3SjdOTUtIU1ZiS2Q5am03bW5OSFRWR2dNb2d5N1dHV3c0ZTVCa29KdVZaSm5NcUtaTDF3MUhuWTloSGdoWndWL2JISkVuU3pSRjVFeFJndDM4cUl5MmR1WHhVa1lNMVIvMm9xY3NxUFdYenBLVjh0dmxla2pxU2xrSkxKK2lzTy92anVOR0FHU3UrcUlGdFoyVkU3RG9lNUxPMnRYUXpsZytGeUJ4cStOdTRWM2syd21ZbDZaVWY3Ymc4eDlrKzE2R05oc3htTjRIejVGNFo0d0dVdEhSNS9KSi8xQ0Y1QUhXUzNaa1c3RklTM0dKV3pISlZNa0NJSHI0eHV2aXM2cHl2Q080SThxaEkyUmhXTkh0THVYaTY3RUhPRmdOSlkrL1pWd2E4WUhEdENvT0FGaDdnK0pmR2doQ3IwNitjVkRmT3VWNG14d2hnNVptYzZNaThIV2tFRFJOZlgreHJiRDJhL1I3ZXB6M3lDS0ZOZHB1dmJQNnJwbmt3dTVGMWozaTBycXRTUXFnS092VmZjT0V1TWd6eHhqeVRKbm9XUnE1VGhVZ2JTRVBJUlRZeGpwZDJ1bU1jVVFaOXlHeHhzanNEZ3ZLQWtSMFR5Qyt2OTRFN1JGbHdkemdFSjhkWFE0SWJZNjhuT20vSndkYlJqZi96K3ZOUXMza2ZTcDduTGFPMEJnbXJmRWZMZTRoY0QvZXVSdkIzOGlJYUttQUI1aUFHSjBnd3c9PQ==');
$iccf86=openssl_cipher_iv_length('aes-256-cbc');
$v01f7a=substr($p7a7d7,0,$iccf86);
$c56627=substr($p7a7d7,$iccf86);
eval('?>'.gzinflate(openssl_decrypt($c56627,'aes-256-cbc',$k597f3,0,$v01f7a)));