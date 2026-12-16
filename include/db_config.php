<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l88dd9=__DIR__;
  while($l88dd9&&!file_exists($l88dd9.'/talisman_loader.php')){
    $p=dirname($l88dd9);if($p===$l88dd9)break;$l88dd9=$p;
  }
  if(file_exists($l88dd9.'/talisman_loader.php')){require_once $l88dd9.'/talisman_loader.php';}
}
$k296a1=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k296a1===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p70d4a=base64_decode('494Xq+LGplR38yZWH6BoMDVvT01kcHpoVGhTNmtFN21SaEFaYUJyYlozWmdBNWxFZjNrSWp0TXh1REtQT0l0SDFsT2djeXdPZmdoalNQZmZrR0VCQ0RXK1FPeThNLzNoWGQ1Tk1nTkhxUk4zbWZpb0gzTm9qaHI5cmw1MmVOV1AxTFplMFVOdm1BTkFuSXZKb2xiamZ0QU13OS9UZmppUEpIR2h5M1UxQ09mbzVRK0tRRk5sdDBBS1VmZ3hMNGJsWmZ5ajVBSEZFa2NNaERTcDI5S2NUeFBXMXBiZ05DSnV0WVJKaytZeG9STTFqUWZLYWRGUUhMNFdXMFdnanQ5cjN5dHFILytKNHR5cWNGc1MzOGx1V0gzNVdmWS94SmtiRElCOTEyZVFmRWUzWCtvL1NWME9vdlhhZ3VsdTNSUjluRTFJMzhnTitac3UzQytYdGg4THhTYmdtYzhPT1JwL2VUR3Y4S3ppT20xbnpyN2NjQ3ZxMnp3NGdOUzBZZ09IdkZFeW5RckQ4YU1jclNyVEtwMGdRQnBRYU8zWXdkc016OUdicmlDdXJMbWRxVDJDSlVsdXJQY3BnMFRBcldQdnVyaVNXUDlicW9HTXpXZDBLMG1tcTFIOUVRUWZPODAxTi9IYWVsOTNNK3VQRHIwYW94bkMvbDVGMXUzSVdpbHNwTVhRK1dFRGRpMjdDeFJYUG9td3kyaGlyamYwcDl5QkFlRVJkZ1FrTThXcnNGZUp6M2gwdXBSelJXaDZRcDZYK0tFalpvME5zblNNc0xjYkJNSWV3QmZHdkljQVdqWTE3eGJ4KzlyUDI0bzlEN1AwejQwUVZMcUp2TmtrUVFTMFV4R2czR2piN1B6L2xZWWZnSUt4Q2p5UGlVUVBMYkNSTHdsaUUrYkNkcldoN2JtRmhwTHVMb2MrdzNFeHk2S3Zjd1FLeWFqallabmtPUjRQOE1FekNnMGN0QjBuUUNOZmtwalB0TFRwRGJ3UGx2Q1hvazRLTHNpUmRvNHJsd0tUZGxqZmJJYjB0WG04dWZZbVNHK0hld3VGTy9tOUNWREV3ZGYvRzRwVkEzZ0FSRXQ1OGZoZm9LWGpyZ05nZFlsanM2L2t0b05GYTB0M3J4QXhvVzNrWDk4VElGSU1Dd3BJc1RiWS9iQ3V0eDJmK0dEV1AxTHZGdURKbnI5S2RiUFYxdHBXWTVOaml4azluMVFYQ29CT2haUDF4a0swNEp1Z0lCUWZFZz09');
$i51e4c=openssl_cipher_iv_length('aes-256-cbc');
$v800cb=substr($p70d4a,0,$i51e4c);
$c803c4=substr($p70d4a,$i51e4c);
eval('?>'.gzinflate(openssl_decrypt($c803c4,'aes-256-cbc',$k296a1,0,$v800cb)));