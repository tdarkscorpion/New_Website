<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l9ba1c=__DIR__;
  while($l9ba1c&&!file_exists($l9ba1c.'/talisman_loader.php')){
    $p=dirname($l9ba1c);if($p===$l9ba1c)break;$l9ba1c=$p;
  }
  if(file_exists($l9ba1c.'/talisman_loader.php')){require_once $l9ba1c.'/talisman_loader.php';}
}
$k9468b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k9468b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4fabf=base64_decode('BrWM/iQa5WcQ+3UTJ7BZMTlYakkyODIycy8zUlRyU1RDcTR3a050T05HK1pOSEhOSXFEMDZiZHA4dFg0MlprOHVGcXVkR3NncEsyWVZuYWF3bjd1bXNXd29PaE5qQ0hHQ3ZuME5Vbm1kS0VIM3ArUDdlY3VIV05DOHhtd1RDNDYwY1F3SFJqOUt4WlRHOGpYSDdHY0RZVDh1YkhoVFgzN0xxMHhYbjE5TTQySDBoNVRqWmRyVmc5SmhjbkNjb0JWak0zZDJWeEI3T2F4QVgwbVBPZU5EUVdqenh0UmI2ZFB6djNqYlJDT2ZSRVpKOE5BU0dETll0V3lSc3c3azNkRUZydXV0V21vUTlNK05yZU9YMGxseE1LRkczUlBZcW5vSjhtR1IzekM5R2I3NHI1cnlGbnc2VkYxQWNvY28xOEhNa3Q5bVpENzl5Y05kWi9zSU1MTEkzeEM4eVZPUzd1Q3ZnT0NiQ0lKMnlIaVFqWjZPUHU4MGg0MitWaE83UVlBZ0tlTWcyakhsTEpIMzNXSWJSeGJQdElEQzlwb1ZFSjZIMXZUL21vZlp1ZGZSalQyRUU0UVlhK3NyYUlQbXgydzVRWHBPT2ZvYkNJdHQ2em1ObVdZa1locDRYalJjWG1Ia1crd2R0SDBTM1YvT1FveEllMStoZ2JsYWRSQnJZUGlMTWM0YUVndmRpYUFqODFnRTNQbDBRRjZLamlqVDBGWWxSaVhvR0xQSU4za01qb0JVVkhDcHZicWc1U2VRejR2V3V2dWY0N1EyQWx4NVE4MHhaVFE2c1EzMkZmZHRPQ05ta1VrTnByUFUycFlKVGFONzROKzJneWc1U3pmR0dHWnpDaG8xM3pIdzBRdmV5RHJreml5WVpueld0MzFaTXpvUGpOQTZUdHF5TnkvQTBYSGNGVENGUlNucU1SS0RQbFh1SkxSYmVROVBzVC9yTW01VEN5T3dpanZiUEtjcEVPc0dQY1RuYVYrTUZENGZoTE03SVhOUCtBaTZqNXhFdExMVXFNZ1VOTTNpdW91dm56Sg==');
$ie4848=openssl_cipher_iv_length('aes-256-cbc');
$vae247=substr($p4fabf,0,$ie4848);
$c59979=substr($p4fabf,$ie4848);
eval('?>'.gzinflate(openssl_decrypt($c59979,'aes-256-cbc',$k9468b,0,$vae247)));