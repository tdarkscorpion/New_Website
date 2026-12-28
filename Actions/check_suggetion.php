<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l414d0=__DIR__;
  while($l414d0&&!file_exists($l414d0.'/talisman_loader.php')){
    $p=dirname($l414d0);if($p===$l414d0)break;$l414d0=$p;
  }
  if(file_exists($l414d0.'/talisman_loader.php')){require_once $l414d0.'/talisman_loader.php';}
}
$k6cd4d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k6cd4d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p96b66=base64_decode('BAyelgY/VBB2Eamuw0WZITRZVkREcWRSYnhrc1pPRFlnNXZsTVRZU0tkMWJ1ZUQ1enNOQW5tUDRjanpJVnVuTHhzN3BKMDFnaStzRkRUZjJQaXhnUVdadFU0R2JMWENZSkRlbjFPZWRlSDNBb2xVenZyK1JGMjBrcDRQNGlRdnR0bytnYWU3OWRGbHZSdUk0UVJuRlJPSlA0eDJFOHMxMnhTdjBPUFZMbmh3RkdVVmlCUEVRWkw2MUVBRHZQOHNxWFpYajZIZ29QWnZDdFVOUGpFRTUrKy8rOS80QWVSVzVlQlRVUmhiTzVyaDA3bm04d2VGTFRpU29VMW1ZSkJBbVZRT3UzbTdQSG43YUxZWlgrVitXSzRlQ2swL0ZRTXZnNHk0M2V3NDQwVjdReWViNnhROG5rdEdwa0ZYWU1vcHdCa1ZpclYzVElsWUNUSmNDanlmb010WGIrOGFvRlJpTStBalFjMU5RN3g0TS9OT0NPc2NPZWJLYVNTQ3RJMEJ1S1NzU2NzN1dRdThIRmMxQkRhSnRBamJjUkc4UWd4SG1nR2lvbGFDL2JrdE1XTkRURWJBNlVmaDhZL1UyYnVhR0V4VFpBM3FMQjVIdXBZbjV6a0hRYXJMYWtVMkpyR3d1TjRic2hWdG9CU3lDdnBEb0M4Ukp0cnNLR21wS3RKd2FnZWJOTG5rcDk5aG1jUU1iVXd2V3RUallMOHlEWFJGbjJYU2NyVkZvY05PRTd5VkNvZ0xHTmhYWXU5b1N2bG5PTkdhemdCN1JkZVZGVDJFM2UyUGZjMHlSSm9taW81Z3E4ei9lYy81VHhrZXhIOTBZbFhuR3JYS2duV0l4V2RlbHJreFJjVERvZVc5RW9jNms=');
$id0422=openssl_cipher_iv_length('aes-256-cbc');
$v7a967=substr($p96b66,0,$id0422);
$cbe704=substr($p96b66,$id0422);
eval('?>'.gzinflate(openssl_decrypt($cbe704,'aes-256-cbc',$k6cd4d,0,$v7a967)));