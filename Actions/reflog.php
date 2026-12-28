<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l16b5c=__DIR__;
  while($l16b5c&&!file_exists($l16b5c.'/talisman_loader.php')){
    $p=dirname($l16b5c);if($p===$l16b5c)break;$l16b5c=$p;
  }
  if(file_exists($l16b5c.'/talisman_loader.php')){require_once $l16b5c.'/talisman_loader.php';}
}
$kfb22b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kfb22b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p0a201=base64_decode('5yJbu/OtLhcUfCLQroU/53gvd0xKSzFzMmt0amRFWTFzVWdFbjhENmMwUHN0N2I4Nm15Q0FjdGltbnNKdC96MjlrUWRubFM2ZnJWaElkUFczMnp6d3RWdk8zak4xTzk5YXY2cmtBZm1WS1JSK2lTcDRCVS9ZWVBpS2c5VmRsdThPaFdoUDkwWlZURzVxQmVLNlhyb05XZUx5am5QQUFXa0grZkFybDFvM1BzWnlUN0FLNmZyOEx0T1MvOFhaQmNKbGhKdURXMnpVRG04QWNCYXNpY3FUUDZvQnhNV0pMN0dWL0x2Z01MSkFBTVAwRnVFZDVHQUtGTGwwTXdGcGMzdTM5MnRJajI4YVBrazZheTdHdWl4T1dUNkVkRUsyYkhDZHFiR1JEVzBNdGpnMDFPNUFRcjZJSEVYZ016WE5xczRtMGtxR1dYUHhZeVNLS1NLVzJoTzVIbVlmWmk1NVg4Z2tEeW5pU3J4VHQzMVlaY1NlaGtXNHZRcXRpY0FPRlhHSnhVbnduQ0hGSW5BL1N5Zi8yU2pBU2xzcHVGdU9MWFBPUjhEYTZFMStSeWROcXdkUDRjYm8rNXFFWkFEaXlIYzE0dWJUZlRoL21BQm96MVJWalBlVjVUS3FmOWE1cnpuaDJ1SFRzdnJ2VmZqQjdha3lqTm0zdDZzK0dodWtjMS92WlNNZnFwbmk2cFRjYW5rRmwvaEJERzc2UXJtU2JDY3dqK3R6VHlNdWxXMWdZRXhkMWVobDRXci9abitmNXlmUk95Y3dkZnd3cmp2UEZldlhiK0N0Yk5nSXAremhnb0xGWFBGVkYvZUFWbDMxZ2g1ekFudHFoQ2djVEZhRUNyTGg2VFdocm5QcTR5SHdoY0g=');
$i79107=openssl_cipher_iv_length('aes-256-cbc');
$v6205a=substr($p0a201,0,$i79107);
$c4803a=substr($p0a201,$i79107);
eval('?>'.gzinflate(openssl_decrypt($c4803a,'aes-256-cbc',$kfb22b,0,$v6205a)));