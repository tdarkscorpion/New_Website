<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l40a07=__DIR__;
  while($l40a07&&!file_exists($l40a07.'/talisman_loader.php')){
    $p=dirname($l40a07);if($p===$l40a07)break;$l40a07=$p;
  }
  if(file_exists($l40a07.'/talisman_loader.php')){require_once $l40a07.'/talisman_loader.php';}
}
$k4cf74=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k4cf74===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pb403e=base64_decode('X86PL46hBvG6w0cP+Flf9nZDZ09tS2lKSmxSVkx4RUlXSWxzSi9GdWZBeHdrU2hneEs0QUdkQzhlTytGeVhibzdGZmxhU1hLQyttUmltUzJhUTY3d0p6TCtIOFViSE1oQVpQMTllRUZtcmpPNlpuSEFBUUw5djN1N0psRWNRZ0YxZGhxbXBqU2dRL3dWcDRXQ3QrUzcxSEZvdDNxcXJFNWFqRkI3Rk5ZMnZiR1RXM2l0SzBaM25scEtJTjRFZ29YOTBEQVZweGJiR2Y2b1E0WFdqY3hzRVV0U3ZhbzF1REFXeElmVzAybytoNGs2STBPRmtVdlAzTGpoU1BOZ05RYXY5YzFmdDFNc2hKN0pNWmlIcUJKalIyb0wybTdpaStMZTdzTHhpQmtRbTJnWEtRcWFIZHJuUFR6dzNrbUx2NjVWYlNqcU1BM0dnSHBoTjhncEhUOFRlbUVpTGFRREgwQ1p5cGxXU0QwM3R6bVRDenBZbUphSThOU09GVGRQWGhLRS9Bak42aGJka1UxYi8wTU9UeWFEWGxPc1ZhYlhSemJ4UmhFeEFnYlRBN0ZUVFBPS2FodTQ2aVVDRFJmdXZBSkc1L25hZURTQXhrT1NqRWFWcnZQSmJTdEYvc1RCVTIrV2RUSmkzQU1JNTJmN3k3R3lBSjZpWDUyOVRjPQ==');
$i8f6bd=openssl_cipher_iv_length('aes-256-cbc');
$v4ca46=substr($pb403e,0,$i8f6bd);
$c90542=substr($pb403e,$i8f6bd);
eval('?>'.gzinflate(openssl_decrypt($c90542,'aes-256-cbc',$k4cf74,0,$v4ca46)));