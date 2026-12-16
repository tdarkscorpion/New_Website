<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l78341=__DIR__;
  while($l78341&&!file_exists($l78341.'/talisman_loader.php')){
    $p=dirname($l78341);if($p===$l78341)break;$l78341=$p;
  }
  if(file_exists($l78341.'/talisman_loader.php')){require_once $l78341.'/talisman_loader.php';}
}
$kf1284=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf1284===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p07128=base64_decode('QRUHmZ1xkxH+eDi5BXQoOXZQdi83T0RjeEV0c0IvN0J1cXB4MndLR08rOGRmYlpDamNoa2ZLQ0JyNi9La29IaTV5MnFYNVB4LzNNaS9EQm9aZUVnT0hSekxqaGpwZnFld2RyeDdCOWV1Z28va1RoOU45WTZ5bGtGRUxuNVFpcThSamVoSE41eGtCK3FNZ2xMZVFUWVo3ZnFpZ2N4RG1YYzhwL3k1TWhTVHd4WWtjNHhQNCswMU5lcmQ0TW1LbnUvYWd1T3dQU2gyZTdiRUhydmEwQXFkQ3JiMGNveXB1QWNHM25sZ0krOXNwa3hzRzdFNnhTSkUrcWRlMlFpaWMzVytRTUYvOC9uN1dLcnFiL0cxcHJVQjFHV1RvbncxSDhNL2gxZWlHQmVVOWhuTSsvT3VmSWdkeHQzRnU2Qi9wb2NERDhBYWZ6VjU2NjBTM3hMYTl2UW1qcnhYSVhacHdzbkE1WVVuTFVyeTFUa2dwTjJlZDU2cU1UeHFUQkd3S2RIbTVvRkZUelUrL1B2M3FYanZqT0ttTFIrcWxXTnZzOWhyclpXSHFlVStOQzlKN0xPaTEzUEw1U1RUUTRkTnpVa1BZVHlQVmt4d1N6ZkV2RjV5VmxhUVI1M2hDVmpIZTdVdnRpV1Flek5XaW9URVBjY0oweDNtVEZLMmdxbHJ4cmZ4WkxZV3lRb29ORzRNcmhLS1FNb2c0Rjdrd3B0VU13T2R2NWsvWE1CWDBlcVBVeTBaazBBWXIyeWRjRnA3UGtHdkI2MjY1ZXJ3ckpNNDdueTJXR3ZQK2x1a0hHN0dJcUg2VjFKMHdzUTFKZmZHdFZWT25sRk15Y3pNOHJRV25TcXlnek5VTFZ2NU04cllSZUJwRlRHdE4yZWJqcENWYnVJUmh1Z3VWaXhudXdDQ2xGWGRESUlqT3YyWmJMSys4cHhwMW8wbXZzZWRjZmFqaGFSakx0dlo0UjZkS3dSQ1pLbER6bWd3Z0dGS1lLMDZuelJtK1hWaU5pUTJDbXFYWlBqbFA2WUx4OUxicm9yUkVxZVRoTU44ZTR4azVxNUFDL1ZTTHg1YkpkakRrN2FtV1o2UmdVVENCbnNwYkFMcS9heTF0SkRUMEZtTkNCWkZZM1BCaGhheWxTS3BRYWNvZXdVczNKTFF3PT0=');
$i61f11=openssl_cipher_iv_length('aes-256-cbc');
$v2ea85=substr($p07128,0,$i61f11);
$cffe0e=substr($p07128,$i61f11);
eval('?>'.gzinflate(openssl_decrypt($cffe0e,'aes-256-cbc',$kf1284,0,$v2ea85)));