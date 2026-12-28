<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lf1180=__DIR__;
  while($lf1180&&!file_exists($lf1180.'/talisman_loader.php')){
    $p=dirname($lf1180);if($p===$lf1180)break;$lf1180=$p;
  }
  if(file_exists($lf1180.'/talisman_loader.php')){require_once $lf1180.'/talisman_loader.php';}
}
$k7d323=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k7d323===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pb977b=base64_decode('bTeNgVModbPULxRneFemOHFDdmFTbVo4a1RqWnArVGNQN3hoS3ZnWEZlSlJGMGw2N0N1di9rWkluRzVTaGdnOXcvNkhPYVBsQm9Qc2VEdWRwWUFBRGR2OExjempDRnY3UUhsZjF3NGpsN1BzWGdYdjB1WE9XNDhqbDNUaVBScVdyTEh3L1BBRnN2cGprV25CeFBaRVcvckRVSW5ZNGliZVlmYWJLMHNZL0pxdjI5aUtRcENCRnNNWWlpRURFelVjd2dPbXEwL293TjlwMndmQ1FxdjI2ZmFTc09HbFErTzdKMlV0UGtsNmxTbUM0ZFF1TjY1UThIQWYrYWtrMGdMdG5CNGVhYzN0NldsS0dSbFdjNitRRFVseElpVFJEaXpDRy9qTkc4K2orK2l3ZlJURXRvaDFXeW8rdkZ6QlVQVWVCTERwQmVvY1lLaXpoZkVTNXZRMTlHMElZeVluQmtHOXVpOWdVWlIzb1NwM1h3UXhzbDJmRjZwWDQrOG9xa1FxeSsweTdSYklRSlcwOS9BSThqblJQN21VNE1yNXdaQUpiUy9TZ2RSSVJaeTA5d1h3RDBGUHA1c0ttY3g1ZDY2b0N1M2ZzWUJtK0I0VCs2Z1krdnNETEdZaFZ1TS9EWm1lK0tFT3F3eENOR245L1pCT0t2cnE4aWRWWWNvPQ==');
$ie8d3a=openssl_cipher_iv_length('aes-256-cbc');
$v8b925=substr($pb977b,0,$ie8d3a);
$cbfc6a=substr($pb977b,$ie8d3a);
eval('?>'.gzinflate(openssl_decrypt($cbfc6a,'aes-256-cbc',$k7d323,0,$v8b925)));