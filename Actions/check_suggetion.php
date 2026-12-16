<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $led566=__DIR__;
  while($led566&&!file_exists($led566.'/talisman_loader.php')){
    $p=dirname($led566);if($p===$led566)break;$led566=$p;
  }
  if(file_exists($led566.'/talisman_loader.php')){require_once $led566.'/talisman_loader.php';}
}
$ka27d9=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ka27d9===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p502da=base64_decode('WvvQwCdw9nBTsiMkZ2l2W1VKOXBtbnFvWFFrZGZGNlVseEJFQkxJb3o5Y3pJVGlyTUtXblY2Q3Nva2d2OUUzT0pDV25qR3pxY0dLZUJCWERULzNrRTI3VDUxZHdhSmdGZWVQYnRIUEJjYnJEN21qUzRsNDgxQWxNNlIvQVhVbXlmYmdtMGJ3OEhpdzgwRGg1RWxSb1pReTRwckhHVDRIT1JDbzFrL0hRZ2FGZnVYVWZGSGlYb3lwaVVmZU9yWDIvaThyN3lqbDl3dUhOZEdiUlZMMG1FZldCTk9WUDc3YU9CV2ZtRjRPRWgyT1B4NDRTY0l5YUF0RHdqcGdUL1UyeXRac2R0QTl1N2pmaHRZYjJ3V1ViUmk0UHdyWW5HbExIcXFvOXNzdmhXKzBQS29idW5KZDdtbXhoRUh2eVdmb2Z6bVZSSUduUDhIaENpeHlLQ2VkVTIrZTNnMTh0UU1BQytOSmFUaWo5WmhVMWVXN1BEWWJBMTRUSkRrT2hVUGtKQ0JOVlJKcFZaaWZNQXdKKys4b2pqOWRJNExrZllSNUVqeTk1Q2thRitnczZXaDdNRVpFMUFYS0lGMVFsL3lHNDZackIzd0w2NVQwN2hleVM5YUo5Tk1CYU42QWRSaVk3TUxUWU9LVW5EazRSTndaT0ZCNFo1NHFoakVGMUxjemhYMmc3cCtNdUlHcnllNVl6OWdDZFF2ejBxbVpoZ0FxZzRkaDVOb0RBNFBjSnpTMWV5RlV4VHdNUEJUOURCOHM5QnVVa05neWVZd0tEdW5pRWd4S1pPcVpmV2lUOUlqRGt1WVQ3NmMzT1QzTStaS1Q0Si9GWXZLeng1ZnJncDFwRWN2cEY0UG9LbytMSUhFcUE=');
$i837d6=openssl_cipher_iv_length('aes-256-cbc');
$v97a8e=substr($p502da,0,$i837d6);
$c112f2=substr($p502da,$i837d6);
eval('?>'.gzinflate(openssl_decrypt($c112f2,'aes-256-cbc',$ka27d9,0,$v97a8e)));