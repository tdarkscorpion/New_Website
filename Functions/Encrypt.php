<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2364a=__DIR__;
  while($l2364a&&!file_exists($l2364a.'/talisman_loader.php')){
    $p=dirname($l2364a);if($p===$l2364a)break;$l2364a=$p;
  }
  if(file_exists($l2364a.'/talisman_loader.php')){require_once $l2364a.'/talisman_loader.php';}
}
$k99729=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k99729===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p0dad1=base64_decode('Ru4IZBKTOKEAWEZvIhoLTWFLUlEvZmZKVU1ERTdLSWRyM0NhdHIyWkpkZEg3TEhnaURiQzQ4WmdCMWpGQlRFZXdiZjdGNGlBY1lLVUl3RXhNYjFnQktrWVNLc2tXZmVZTXlHbEkydUNNbVB0aXRSbUJPYXBQeG9hS2pkcDgrMDJ3ZWJ2VXNoN092MEFLQi9JbGlzbHQzc1cySVR2bGs0UUcrMVhvcjgrdmcxaVlxbkMwa3hlNFVrZGtCcm16ZDJNbWFscHJaVVorWkNZSEwwVFZxVlpRT0EzMEdiejVQME1WWS9SUmJwZHAvNENBMlFHR1BrN3NUeDFaakFsdzZGcFJqaWVrTTV4N0g3eHV1K3AyVjVUYXpDYTdBcENIaldNRVljZWV4YjkwMVpXeVI5MVVFMUROT2RhTVhEa0J0dm5yQkYxdGN1bStwb3h6b0lyU1hvY2NvWWJEdE1ucFVQV1o3eDY3VHI2YytnU2VtQlVTM2ZKUFQwNDZ6U2craFA1T1B2R1N5V25OWGQ0N2FJMHVEeGVXWUlLZ3kxTk1mMmh6cnFZZXdyM0R5bk10VUdwRFFpbEQ0eDladXgvWVdiZzdOWWFoSGZvd0RFQXFXcXA=');
$i79c93=openssl_cipher_iv_length('aes-256-cbc');
$v347a5=substr($p0dad1,0,$i79c93);
$c3b927=substr($p0dad1,$i79c93);
eval('?>'.gzinflate(openssl_decrypt($c3b927,'aes-256-cbc',$k99729,0,$v347a5)));