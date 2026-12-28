<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ldcd3e=__DIR__;
  while($ldcd3e&&!file_exists($ldcd3e.'/talisman_loader.php')){
    $p=dirname($ldcd3e);if($p===$ldcd3e)break;$ldcd3e=$p;
  }
  if(file_exists($ldcd3e.'/talisman_loader.php')){require_once $ldcd3e.'/talisman_loader.php';}
}
$k5d567=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k5d567===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9c03f=base64_decode('yJZl1Dx8Zh/pcQo0oeg6MjB3NEJ6aWxtSkZvUStRRVIxbWNJZjFROHlFclBCTEhlWjlXMldRQ2h3dGpnMklUUjdzc3FkenIvczJUbm1PT2dWMzNHRGdhcDFVSDJKMmRwN1dUaHlweGVXMlE5Vm05ZTgxdzZvNDBxUmhzVk5ISkhPbmpOWjdqdFhuT1RRZkppamdvZ2htRy9lMlkwZVRWUzFETzRteHFISU0rTjZFbkhNVUJsSkEya0prcFhlN1JWMktjejZtTkJScmNiQjB2Ti9GQk9ZNXBxWWVlRVhtMmIxbkZqZDRYUmVOMDk5R3ZTbVdKcWdmRWcrY3YraFBMaGlhMFlha0Y2MTI1ME04d2ExdWJ6Q2F5eUx5V08xbllRTDFjNzJnRXRtMEdtbHNMMlFIcEFucGRnYS9jcFBGcmRNcjRUR21WcXNlb3dqOURxMmw1aVFsQUd0dnd0emFrYngwenFHbzc0Y1ZrNmZzZTc4c1NiQ3BYV1VxTERRd3liSENXbzRTdU54Z25CdnNlaUErU1kxZEg1alBySklTNEtPRWw2L0l3QUhqdWpPSzRuZGJINHBvc0k2UDhoK3EvMTNTRHp5MkdZdnI0Mzg1UTVZSFg0YmpDZVNGUzZJeU51cmhSZW54My9pckFnaGdIcnNpM1hNNC9iQUt2NzF2c3hma0tNaCs5NGFrRmt1ZnAv');
$i0bc60=openssl_cipher_iv_length('aes-256-cbc');
$v738dc=substr($p9c03f,0,$i0bc60);
$c23f3a=substr($p9c03f,$i0bc60);
eval('?>'.gzinflate(openssl_decrypt($c23f3a,'aes-256-cbc',$k5d567,0,$v738dc)));