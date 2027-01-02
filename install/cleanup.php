<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l3f31a=__DIR__;
  while($l3f31a&&!file_exists($l3f31a.'/talisman_loader.php')){
    $p=dirname($l3f31a);if($p===$l3f31a)break;$l3f31a=$p;
  }
  if(file_exists($l3f31a.'/talisman_loader.php')){require_once $l3f31a.'/talisman_loader.php';}
}
$k974ee=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k974ee===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$peefc1=base64_decode('P2z5UuN9yea80q7T2Ki8H0dHZEE4Y3N3WXd1aDFPdnhqNjJDY3hlVHErZ09heFFHNFZsZllZdjNhQWo4TXMwUWhtQ01rZm9FN3NRclNUeW5TR1Nyb3g3MWZkMzI0ajdFbWpzR3BxZWtmelJibTVlSUxPQ2NBRkowQytEaGg3RDVkaUVybkZLK2dBWWF4c0JiTDFZd3oyNHNPMEpJY1hKQkx1V2tydGFFR2tkRHN0WVFvK0xacWdMaDV5RnAwQms1YUp3eC9nWWdxSTREcFJaMEJsRHN4dWxBd2IyeHBsb1dRMFBCdVpKWEVjQ29aaEpCK0ladHNxRksvWm0xcFRCcnk4b242UGNKaXlBVTBPTVlPcUxMTUpjZWZNQWloYW8wQ2ZuZ3VhNG0yK1RMRnhya09xc1lkSlB2VWN4ckZUVXQvL1JvWWRRSXFoVkFLMW5LOHFoYWYxa2N0Q2xaWWUvTFVJSHZmRWpiMXlmS2c3L3VkdS92RlR2RlZtUDBMcmxCQ1lUaVhlRTNEeUFKN2N4SEtWc0lhUzdmNURTTkJnM1FGdHkzY2dUcHJQVlNnSGxjTmZLKzV3NzBtckcvMTZQcEZDaW8vSDM0U1VkcHBocHdjUFA3Q0l3N2tEYmUzOGsrRDBvb25hdG82d29pTkt6Zms2NTgzd2NKcWsvM1FoMTB1K0VtUzY2VHlzQVVoT2R4amZrbHBZY1dLeXBoWmtFWWo3RGRZNHlOL0dxdXBjRHVacnc1blNoVXhiTS82R0cvbDN5RnA4VWlMN1ArcHZhb1FuQjk1S3lmWGd2MUpac3hPVWh3RVFUcjQrdFhENGpoVXhZRCtlZ3B1S2hsL09ZRXdVeXc4MlVJd00xS3d4bjFha2ZEZURoYU84ZXdnZ0xDL2NKMTZseWJoMFlBT0hsWEZEMCtuNE5BYjVKYWxsYVBiNm5uTjB2ZlpzQjF5akdLcVJpZ2wxaCthTUhwaVZ0dGJHUnl1eHhNZTIwa0ZQNmFwZW1nbi9hMW1ZWlhiU0tsL0t5RWdrSzQzUzNxd2c3Sw==');
$i696a6=openssl_cipher_iv_length('aes-256-cbc');
$v8e729=substr($peefc1,0,$i696a6);
$c4ef6d=substr($peefc1,$i696a6);
eval('?>'.gzinflate(openssl_decrypt($c4ef6d,'aes-256-cbc',$k974ee,0,$v8e729)));