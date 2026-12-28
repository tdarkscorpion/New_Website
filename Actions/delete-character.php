<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l20f78=__DIR__;
  while($l20f78&&!file_exists($l20f78.'/talisman_loader.php')){
    $p=dirname($l20f78);if($p===$l20f78)break;$l20f78=$p;
  }
  if(file_exists($l20f78.'/talisman_loader.php')){require_once $l20f78.'/talisman_loader.php';}
}
$k7ba8b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k7ba8b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p8ab05=base64_decode('92t9SPwJU6HnUSw8a7tjrkdnTkx0TlJDV3ZzRUtJK2g2eGhQU29jOXdzczFmd252TE9JcFdJa2poMnF0WE1wdmtOemJYVGpGbTJtdnplcllIcFdKOU5wS2M3ZW8zL2NZYTd1enFlREVPVU5DWGpOUXJVL0p5cFNPdm9ub1NDa2NNYVpLUDYzZng2bmtyb05SRlM5VEdUUU85d2l2VUtRTzJqZWc4Vnk4Sm4vK011V0ovQlFIVmNtNnFlalBpNmpmVHlkR3lURkpla3V1anRIR1kxU1gzeHdnRmpmOVg4YzA1MkNzbmpyTWRKYk92RUJZY0JaTzBrdGw0bllHVnJmN0xONHVOeHg0R2c3ZHlacHRhV2hYY0RGc3RCSWl2UFNiTlNIcDVTYmpyMDR5azU4aHdoMVhnelRKU1QxZ0lzZWo0L2UxTnp6dFZzb3FpSmpqYTZnYm02NHNHWHY1bnNieThidmlXQXZNZFdOWnd3TGFYV0lHaWYrWmxVQUgzSndzYTBYczVweTc0b1QwWWs1OGFveHN5Vy8rQlJ4aXQ4YzJVNWVsYkd0M01lT2E2NjRQdTh1T0QwbzdBWFlQUEVzRm1VREQrSzNqcU5ad21uZUF5aHBvMVhIMVhBVDhveEhqRmxRTndDQzVMd3pod1VSa01jOGg2VytHMmdsWmZWWXJhWWtMRXZ4Y3JRNnI0dVFnM29CY3J0R1dBRTNRZk9IdlVMYmZOZGhhMUpMbWtHdlh4bUlwQzhLZ3NNTDhYR1JLSGtQZ2V1YTlySEJQSk0zelFVUkJQNlNjcktwTW9XTDRhQ0djQnc9PQ==');
$i331ec=openssl_cipher_iv_length('aes-256-cbc');
$ve12cb=substr($p8ab05,0,$i331ec);
$ce4da3=substr($p8ab05,$i331ec);
eval('?>'.gzinflate(openssl_decrypt($ce4da3,'aes-256-cbc',$k7ba8b,0,$ve12cb)));