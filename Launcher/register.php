<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0a322=__DIR__;
  while($l0a322&&!file_exists($l0a322.'/talisman_loader.php')){
    $p=dirname($l0a322);if($p===$l0a322)break;$l0a322=$p;
  }
  if(file_exists($l0a322.'/talisman_loader.php')){require_once $l0a322.'/talisman_loader.php';}
}
$ka602e=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ka602e===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p00e83=base64_decode('V0uA2DGt5dTgCAi77lQiuC9lbjlMS0J4cXhsUlUzOUJQMlFERUQ3R0JHTXIwcHpQb0xkM1JoZDNrRVY5dGhqUUR3SVJ5UFJyQzJxa3JFaTZxWXVVUkZlbEhCSVF6REwvSVZmWGtrZHlWeFQ4VEZ3Z3BEQXNhT0k3VTBCQW5Pa3M0QXF0QkxqOHFyVmUwQU5RSFNETGpWWUE5RlZzKzRYeEdaeExzT1lBSEJCb3JoYkp5dW1DdXhYQlJVK2M3QTVyREtwbk8xaDg5emlQVUZhdjVrazNkY0dBaUIzY3hyNTRjUmpDc01Wa0NLNUtXVDV0UjNlQXE5c2h3MWVsTzJGTVRQak4zemF2MzlJWGIzTFlybWkwK1ZyMjlTZWFCbDkrVGNmWjNoREVDNkhVWWpnaTcyYSsvY2h3MkVJSjNGbVJ0clloSjEwUzl4eHdIczlHa0FqL0p4YXppOTl1emNCUy90WEFqN3ZYR1Q5ZnQ1V2FPdHVNODNQZnJaQmMrREZweEkzdnlaWVIrMHRYMFNHeSt1dWdwWlNMRXJ2YjNWZWZDcFRiYXIrcW5waU5EeHhlc2d2NjQvakRzc1N4V3NyZ2JobFllWmE5eWREYnN3MXJDNlhxbHB5WENlQUVSL1pwNVRVMzRlOEsrSEtLWjNsZWpJbk05VS9pcGY0MmFTTXNSWkxIRmxlNFJ6RzY1Zm5vZDFHaUxlenNSV3BoMkpxeXBJQ1FaVE9xWTQ1ZnR3dkVBWFloNGlRVjNzMk5NTHN1SkZ4SUYzZ0NIb09VMFVPTmZ5Z05QdFZORlZKRzMvTmxsaithYnNyWWFQcU1tRlNGNkNUZWpmblo4cmNmOFRwV3ZDRUx2OHgzZmJSVDVjZ2ZteUFXUWlWUTdTVllwUitFZktUbms0cW9zN0FvZWlqRS9rUTAxZDc3emFFVFVaZkRJbHBSQ1l5SDMwNGpOT0o3Q1hteW5yWmsyNzE5bE92eWdRdUJSVkVNTmtIRVlsbDJZTTNTeXVzT2FhaUp3WTZOekZLOC9TQklRTEFUWFFZM3dsTkN2cGhWNjJFY3dVU2dKaUEvVnZCZXBHVjZUK0NVdDhzKzdHNjdDalFqVzNyMFBVQ3VkTGpzYVk4T3M5RlY=');
$i61749=openssl_cipher_iv_length('aes-256-cbc');
$v968b4=substr($p00e83,0,$i61749);
$c8a5b2=substr($p00e83,$i61749);
eval('?>'.gzinflate(openssl_decrypt($c8a5b2,'aes-256-cbc',$ka602e,0,$v968b4)));