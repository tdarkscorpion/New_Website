<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf41f1=__DIR__;
  while($lf41f1&&!file_exists($lf41f1.'/talisman_loader.php')){
    $p=dirname($lf41f1);if($p===$lf41f1)break;$lf41f1=$p;
  }
  if(file_exists($lf41f1.'/talisman_loader.php')){require_once $lf41f1.'/talisman_loader.php';}
}
$k22449=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k22449===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p28fc3=base64_decode('oV4SZAxIwj3bH/Vb69UchGRoakFSZ3hVNWhZenNoY0JKTVlZY3dPRis3c1NOczBNQjJHZHMwSGQyd0hxNzhVNjAyY0FZMzVPc09KZm1WWWQ1bFhUUitZMXN3ejFIU3FnQ0lwZ1ZHemRiQm1iVldVTU1KYTMyQ0RiQkF6Yyt5dzVqMzNkQUpZSy9aWVlBZ082bStMc0Q3d1ZoNVVMUnMrbEc3RWpVK2VmTTBGemlyNGl5YVhhMlpmRHc0UklkaXZMdEQvdzUxbE9CMnRlcTZXQkdWNTdYVVNZT3hta3h5S1VqbUY0N243ZGh2K1lQbE5vTUpCOGZjR1FUM2g2QWRyWVBwT25vUUEyVjRaNEo3cllDTUZNd2lVVzlpY1NiSGgyQUdyckdrTjJPTUhId1FCbUFOWXU1bzNJQUlCOFUrNlpTRWRJZ2dMYkc0SU52SXpya0tkUjRJN3hxMEpOaS96d0RmUGRtWndHVGo3cUNudEk0QU5VczlVa1hBOD0=');
$i1ef8a=openssl_cipher_iv_length('aes-256-cbc');
$vcaa70=substr($p28fc3,0,$i1ef8a);
$ca17f8=substr($p28fc3,$i1ef8a);
eval('?>'.gzinflate(openssl_decrypt($ca17f8,'aes-256-cbc',$k22449,0,$vcaa70)));