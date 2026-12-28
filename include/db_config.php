<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0ab54=__DIR__;
  while($l0ab54&&!file_exists($l0ab54.'/talisman_loader.php')){
    $p=dirname($l0ab54);if($p===$l0ab54)break;$l0ab54=$p;
  }
  if(file_exists($l0ab54.'/talisman_loader.php')){require_once $l0ab54.'/talisman_loader.php';}
}
$k4f618=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k4f618===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p5b046=base64_decode('v32Mjwz7jp1VZIXNisl9S1NZTkhxVCtQUXhKQUZlYmdhOUgzbmdDVFhiUWhhMXRSV2tQU09LY3owcG82eGtZemJYUkozNGJGTGV3ZXAvS1lOYW03ZzN2aTJlK3N2VUp4UmpyKzg3SGVCOVRjcFNZUDIrWU5BT3VhVHhaeHdNUS9GRHUzT0o4bEZBd3hLYm1VcFZ5dEV3WlFxSDZBWENiSzMwc25nd2c5R0tjbkVwUnZzYXE2WUYxUjFCMmpBZ0toTHRQK2JQRGNVVlM1bDM1amhjejVDYW05dTQ0cVEybDFvcmkyM2FYR0V1OFRDb1hzYmtubldkWDJXMWNYT1QvRUdxUGlIMGFvTXltaC9IYTJ4dmxjbjZqN1BieWNla29iZzhEb0pYNDVRTUk4aG1kZDhOYVA4ZVFoaDV4SWZzb0FYSmI0T2FORVBEbDhBb2RmS1BIMVJzVUVNdEc1YnZCM3ArVjRsMS93V09DMWxqTU9sdzBQbVJQMXJNdlREZm5MTmpyS21CaW9HVExYZVVUOWVzNzFiYWwwUjZneUJETnNGTThwNXZzUldMUFVKL1hkWGRna29lVDNudDFielNNRXppZkg5UE9laS9uYTAvMjhzdFF0V2lycFN1eXRoeWlkN0lJcGVJNXA0czl6SmUxdnRPUDNpY2s0ejZZWkE0M2JlNXQxakNTbEZPS3JuSGRzMXE0M1pMK1lSSjdVMWs4QmsyWHd5SDAzbm5QZ3hMTU90bnBOenFFSTgrWk9XekQzNElHRWpHTG1lb0c1cTF1a1gxeWxwNERVWG92MjZ3dzNHbmlFbU1LcVhqZ256eDRiZnhSMXVoYnNOcStVTzluRVRyRXVOY0NjU005L2JFRjNtbW9NazFWMmJ3YjdTZGpxQitYdWhWSHpuWFQ0S1BVV0lZRTdBbnlySDRJT1JhZURwQk5pQldydkUwOHdrUngwRjBzU1VTZlAyTHVGTXFwZ1crK1JseTVIdGxoYXVXODlHSHB6Vkh2Sk40S2JNYUhVSGRNNDZCY05uTGVmK2dDNk0rLyt0a1lmaVRCbWZIV0lyd3JHMGlyOENQbWUyK3dreDhLSVBIVmZTeDN0NXg1RDU2UktjckptMXBsUkc4c0VlcDVBY2VMZXpsTGdlL0hZZFBuNlQxZ2xDbHEyQ3ZvNWovNnZYK2hmTnM1emR1eVdiVHgyczhYZ1FISm1TWUlmcFgvL2o4T1pBV21GWUZaMXFlM0ZMQT09');
$ifcff6=openssl_cipher_iv_length('aes-256-cbc');
$vfe662=substr($p5b046,0,$ifcff6);
$c3de52=substr($p5b046,$ifcff6);
eval('?>'.gzinflate(openssl_decrypt($c3de52,'aes-256-cbc',$k4f618,0,$vfe662)));