<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ld6e52=__DIR__;
  while($ld6e52&&!file_exists($ld6e52.'/talisman_loader.php')){
    $p=dirname($ld6e52);if($p===$ld6e52)break;$ld6e52=$p;
  }
  if(file_exists($ld6e52.'/talisman_loader.php')){require_once $ld6e52.'/talisman_loader.php';}
}
$kd7bca=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kd7bca===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p0dc42=base64_decode('pfY1BTsawJv+CUpITTZcDTdqMTAyUlgrbnNrOTY5cDBjdU1DaGEvaDNyYzZFVDQ5a1E0K0wyc3BYaFFITXRyZUdmejdRQUZaZGROdDA0SjFTSWFHeUFwRCs1N3pJblFIQ1c3UUZXckNnbkE2VnVKaEd5WXVCclBjQjlWNVR4N3BRUm56OEkxU212ay9KVWExQThEMS9Bc2M4YUQxaWVwQ0UvNjhDZTIxbTlZeDVCbm15WkxqbFgxWUp3TFc2cVROQTdkdnd5Tmh1blB1M3RLTTAzN2x6ZG1Sd3ZTZWZFSEFnRVVycUxiaTZQZDRxVDdhV2NzRnh6Wk96TjZjSS9GT05iVGg1NEsxZDI3SGFTRStRM3ZhV2dFRlcvVkd2a3BjK0NlWHdGcHlwemhPQXgvY21CSVBIRGFUSXBPVHVHd05GMkdaVm5pRmFkUFhFekc4RElZY2ZXTXErTXNDM0hpZ29SdEJBVDQ4RmJuTFRJa1Z1MExrUGh0ZnVKanZmZ3J2cGpkMjhwcnFkdjRhYzB0WTJjNGhLUTFQeGxBLzU4Ykh1c3Exb2VZREo4Y2ZVdXVPTUNHQXl3a0U4eUtBQmg4bnZ5RzFCbHBxYm5aWFBoai93Rm1IM1ZuS1llUlFMdlppbVRqeUpMUFlvZ0xyUDhTb2d5VDYvYURDZlAvR0FHOXBzZ2xwWktmc2Q1K1lhekVGYjc5YlA0WXM0eXJzRXduUm9UNWorMUN4MGZnZEFwY084SkxZWmd5SEw3VzVIanZMSENJVUl0TTFCdWZ2MjlyWDQ3eGZ4ZGx5VVFUWlJtMU02dDJnOFhPNVd1bWIvbUVDcGZoakxXRjg0aE1jNnpaUkVBSXpNZUhlSG12ZGIrZW0=');
$iea861=openssl_cipher_iv_length('aes-256-cbc');
$v5bd9d=substr($p0dc42,0,$iea861);
$c2067f=substr($p0dc42,$iea861);
eval('?>'.gzinflate(openssl_decrypt($c2067f,'aes-256-cbc',$kd7bca,0,$v5bd9d)));