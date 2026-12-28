<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l70578=__DIR__;
  while($l70578&&!file_exists($l70578.'/talisman_loader.php')){
    $p=dirname($l70578);if($p===$l70578)break;$l70578=$p;
  }
  if(file_exists($l70578.'/talisman_loader.php')){require_once $l70578.'/talisman_loader.php';}
}
$kb8576=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb8576===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pcf256=base64_decode('j+y3kppIsFnNweRPRCXapFpKdUFEYWowZW1BaUVHdC9GRnQ1MzJyemNub2d4aTAzMWRrU3dMTExJbXNhRUJzZjBHcmpJZHVaaHVsZU4xVU1tOU55cjdOcVF2Tlo0RU5vY0NRTkhES21ZUUcwK01rSE1VUEVkc0wzZktiM3UyUVRXMDlHWDRobGtIZldJOXkrRGNxclZkdXZJQ1V0VTFKUXFack9JeGJ1bDBpMGtwZXRFekJ4RkVjcDZrOExvc20vZldpY3IvM3FEb0wxTTdZN3h4UmZpMUtSWFN0TVVmd2Vvb09LcFRkU25BNGczUTMzc2x6UlE5dDc3MU9BdVJJSUkvT21pUFM3MldycXFpUWN6UzJVaXQvbHViQXJZN1Z2bSt1RTlEaWl0eVpyUG9xdlRQMGpOQTZlZmliYkQwN1QrbHdYMTJxRThsRG1venZHTmVvWmJDTG93YTAxVGxMVnUwcXFDeEFxUFJiWTlJd0FGeVZTSnhCUHJmdTZXSmJOWFpoQ0tnN1R0UnhSb1k2eFFJSXNhUEFTNlU4VXljSHpSNVA3UFRQQzBqSnBWK3dTa0VJWGxvNTZ2aUg2a2RTSWMvazZEZDd3M3RlSWhhRmlOeW9ud2ttc2t3SUUrWlFXUm5ENmhFLzVxVkpCa1VvS2VCcCtFK1JjNHd2K2NLQ3poSEJ1clMrV3pBdTBPT1Z6R0V5TmI5YkNRSW5uQTg2ekdqRk02THJ5bFl2eld2dks3RloyZWtyY21QNkIrTG12bElYZXRkQ1pFSTNhbzhFejNxaUtGWlh0Qlh4c2RwSXhMamxyamc9PQ==');
$if6b38=openssl_cipher_iv_length('aes-256-cbc');
$vba14e=substr($pcf256,0,$if6b38);
$caaffc=substr($pcf256,$if6b38);
eval('?>'.gzinflate(openssl_decrypt($caaffc,'aes-256-cbc',$kb8576,0,$vba14e)));