<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l4108f=__DIR__;
  while($l4108f&&!file_exists($l4108f.'/talisman_loader.php')){
    $p=dirname($l4108f);if($p===$l4108f)break;$l4108f=$p;
  }
  if(file_exists($l4108f.'/talisman_loader.php')){require_once $l4108f.'/talisman_loader.php';}
}
$k2d498=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2d498===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p56b8a=base64_decode('+GL5qMw41EGNiW/CQ7XrskRRcWFZLzJUbDJEbExIc3JIVXZHYzBXMkQvSXIwZ2NKeTBza1hPODFuekJrVXhIWG5vUVlmT0ttNzJlRTZrOFFCc2hWYW5DSjVMUkF3QlFGczVmR005K05JTWpBM3pUZldEcmF4bGlwY2wrTWY5TXNKWEVyeEVRQnBLUG9peXRaUWluYUpkc1FNVW5jdWt4YnBlQUNtWGRkWVliM2dSNUlEN1VsNDNGcElXRjZRdEwzN1FCcG1rTWZ0RVl4cFNOcW16K2dzU3JPYmgzVDRrMkJKWUwrR25VQ0ZWRU9WM3U4dEZtSFFuZnhKYXRPdGJHck92ejFsMzFQbWpOYkJqVmFmeWhTaU1ESWJ6bzR4dFhXdnVhaGxPNmhrZXZHUVlpZHBWN1U0NnFYSlFCQ25zL3RZL0hXVjlKb0pSS3dBRUlO');
$i31fa5=openssl_cipher_iv_length('aes-256-cbc');
$vd0bfb=substr($p56b8a,0,$i31fa5);
$c18996=substr($p56b8a,$i31fa5);
eval('?>'.gzinflate(openssl_decrypt($c18996,'aes-256-cbc',$k2d498,0,$vd0bfb)));