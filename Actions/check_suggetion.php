<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0b826=__DIR__;
  while($l0b826&&!file_exists($l0b826.'/talisman_loader.php')){
    $p=dirname($l0b826);if($p===$l0b826)break;$l0b826=$p;
  }
  if(file_exists($l0b826.'/talisman_loader.php')){require_once $l0b826.'/talisman_loader.php';}
}
$k8abc1=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8abc1===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pab7db=base64_decode('3eus274YHCCLo7douKQg9GxYSmdkQ3N2Z2ZMUGVveWRscysxZGQ1bC9wek1kMm9JWU9lb1pJdWdDTHhxUWRDSDNUSjg3bTFXem50S3crUzdlbzJqcTBPcjJSMDRNUTRLOVBiQ04rR1dqVDRTU0ZjS0lHZnZxUXR5MGxscGo1dDBackI4S0VlZ3dlYkhqSkR1OXNsc2xobjdwaDZadHFsU2hzamk0RUhPTzN0NnhMc0l5R3I2VjJhZ0ttZHh1c2YxaDBnbG5yRlB3U1ZwQUdablIvbTgycnhEVGxqMU5rcENNbjFQSTZ5NUl2NkRCeVdBR0x1ZHROcTdKVU1CTVlCR1p6UVcwQmFkQmJFRm9ud2pKOXI2d0xKR1VEb1gxRThJRUVuVWZoT3pTRVdMVjM2TXJJYVdkRStBMCtnc3NLL3B6a1hFMk5PdzJydEQ2cnhGM1ZXZzl6MXhYcHRQdGhxVFBOT3Zta2UzTndwRVFuMXUrSlVoamR0U1k3c2tveFBzZ2poNkFhbjFWSUtUWElGM0Z2RmVmNVlybU5kbXZEZDB2Qko3R2FyQW9RYlR1cm9ERHU2YW90M09DQjVrMWhJT3ZKYXhUTnpBZFBJQlRQOGRDcDZuTkhKazhpcUN5OExiR3pjeE5OTFZzVEo2aTlFRzh6YktCUzBVa0hSRkhZOHhIYU5GU2szdHJoSmJBTUdyN3NHVlUwL0UvMHdTRUNxY21kaFVHMExvS3ViNWZ4Q3ZOT1IvcDAyNGJUb0VDN0dSdzJ5a2dnRlEvbWUvQlIrUGhrZmMrTXF1OWQxdi9ic1FPQm5Jelpjb01LOGdUMTVLcmV6cHcxcGFMU3BmTjhQK0ozcDZPZ0FPQ2ZUU1kycWg=');
$ib7fb7=openssl_cipher_iv_length('aes-256-cbc');
$vb27de=substr($pab7db,0,$ib7fb7);
$cf8701=substr($pab7db,$ib7fb7);
eval('?>'.gzinflate(openssl_decrypt($cf8701,'aes-256-cbc',$k8abc1,0,$vb27de)));