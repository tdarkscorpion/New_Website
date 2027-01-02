<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb96a6=__DIR__;
  while($lb96a6&&!file_exists($lb96a6.'/talisman_loader.php')){
    $p=dirname($lb96a6);if($p===$lb96a6)break;$lb96a6=$p;
  }
  if(file_exists($lb96a6.'/talisman_loader.php')){require_once $lb96a6.'/talisman_loader.php';}
}
$ke9a4e=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ke9a4e===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p48d06=base64_decode('E/gCwgPb7YZM5f0mLHOv3HR3U2JMVVVzOXhRbDBxTUpHa0VZbFJ6dWt3ckhkUENKbmhGc2dOa2xBd0I1d3pDY01NS1VGWVpidEk4MW14RlcrUWZUZm9VYlQ1aGZlSjloOE1vUzFlNUxIRTk3eUxIMVlyZzdaZ1dSZUlRckxjeVRkQlVWNC9sN2lLVGR4K1lVeWhZYzRTL0NTVkFCSThJZ3FxVGZCMHZOTk5TRHJTaGlGN09pWFU2cjNWWUZPMlJRNm52YVZPQ2U1N1UrY3pwVEkwVi94QWFaVCt0QjYxTGJxeE1sUTlwdEFEQjFnU2FvVklSb0gvenZLTjNac2QzYmc3WEQ3MVpKY3g0bmNxcGduZy9CQmE3K3dBM1RrdklCekwydW9ndmJpUy9TdDl3NUNUa211bEswZ1ZQbVpPQUgybFVldkFncW1ZckZwTFJWN2hyNUpyTHZNc2ZsNy9uZDVXSGRXZWZGWW1uVHNOc1YwM2E2d0FKNVZtRnFrS0dmSUN4RS9EQ2xoU09OV3NCWmJ6WTVUUGo0US9ZZ3k3MTlSaGYvNzc4YUV1MDBVNENqN25mL1JQT2lwOFBKMlRtM050RFdCNjhDQmNLQmpyUFlOMEJpenVqcVZwQTJ5ejRRb2kxTm94eXhmdENFQUlSSkdDODRudmEraS9rY1Y0UjE4WVFXYWlhTnZ0U1BHT2pSa3RtOXQ4UWZ1aHp0dHExOWE3N0xZbjByNVltTEdQMFdmZTA3UTFnT1lycjlRaG9jQ2pvRTAzRllXUHFoRFRpcUxocHNPalZxQ3dUY3laUXF2NlVNZFl6anJqT0t3WjhFd1NqdW9qM1VXMGovcmdpRjV4SmZST1cwM08vTEFiYzdseW1Nc3paUEpWOE9PUklXZEpmVGJtWUw3U0ptb0gwMkQ4MWcxRjZCK2dmdi8vWE5JU1BibGM2UTdTSW9QMEgyaXVtQ01vaVEzNHErN1NGNnRHUnRlbjBZMDJvSmlzWlkyNmZwN1l6akh6aTdIVEhvVTV5ZWtZZEhXWER0M2J0U2Rod2xjR3haN3VEMjRDVGMzdGVnYkR6K0hvcGI0citKUzZuVjVoQ1pQVS9ZUHJQVmRHc2J1cWpEQ3VZb21yL1V0aTUrZ25reHdSblhTTUROMU9obWlRPT0=');
$ib6c9d=openssl_cipher_iv_length('aes-256-cbc');
$v9422b=substr($p48d06,0,$ib6c9d);
$c79623=substr($p48d06,$ib6c9d);
eval('?>'.gzinflate(openssl_decrypt($c79623,'aes-256-cbc',$ke9a4e,0,$v9422b)));