<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l6b78b=__DIR__;
  while($l6b78b&&!file_exists($l6b78b.'/talisman_loader.php')){
    $p=dirname($l6b78b);if($p===$l6b78b)break;$l6b78b=$p;
  }
  if(file_exists($l6b78b.'/talisman_loader.php')){require_once $l6b78b.'/talisman_loader.php';}
}
$k558b7=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k558b7===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4026a=base64_decode('nZDJakE52G2lSJ3tcQejmGZKNGNjSThFS0VCQjZMMzRVdm5ycktQSVdod1J3SjRxdkk5V1cvb3pBcktlSU1sWXRCKzkvR3pJWm91MGE4WU1HZ25IdVhwL1ZCMXByOGhBcXpHZzFocDI3RUJnWVlrblB3NW5FMVM1N3RlcUJhZ0w4emxvdm1TMThMd05mOGpRbWhCVWx4RzZKaEN6eVVUTGhGZHl4V3krKzZkU2lBblR1Z3ZQc3kxdndIbU5vaUl0dmRpZFJDOXM4ckx4K3ZPcDNVZDJRZDdSUDU2N0RxcTQzU2hheG9Fa2NPUVBJS052a0NVaHNmWXMvdHk1RjZOandQQnoxSm11eW9PZElxbjhUQU13Vi9BY3ZWNUxybjhPbk1rZTl3SWVCbVdyOUxQUnY3RzIra1p0cGFxVjEyMnFWUVBGODB0TlpTSHI3THNROU5LeS9lRk5tVTg4eXZNbjdMbnRvcWVDcUViYXNXRlF5WjFQUXNHUlJ5dDE4U2srclk2MThRM0xJdUhPQ2pQa3Z5aHNWaDdMa2hDV1Jxc1NFdXdFdVc3cXVuTXFPN2V4MG5jZFNTUjVWTmpGZFEwMmJuZVFuVXNJaFFYMzlOeHgvdlYwSmE4b2FBTmhSbFk3OFJNV050RWoyM216a011MjlYaFdGdkZ2L2FIMGQ5SjhzaUFDVFJDSDd5MGR4UTdVRkNSbHhzMEdoRWxkV0tjQmhMTjF5ejNneHpTRVdFNWxPZmpCNUpNNDNydUE4QythVE90MkxPRFpHb3YxUU02NU5IdW1xVmh5Sjg3QmlPRDlPWDNXS09aemM2RmJKQlZZU0xIUkFSNmIxb3Z3KzFpNDUwcWV2MDlSUzVzdTJqR0E2Ykt4OW1aeVRwZW5qRXVuQnAvSWxqV3IrZDZZNE5EZmRhQVJNRi9ZanlqakZpQXA4YTExVGtIa0dmdXl0bWo3UDJnR3ViNlY1UVlDVDFwQTFhZXJ3YkFGajE3SVphQ0tPZURnL1ZkbzBMUGpJYkFuZWJjSnRMR1FrRUc1a2tXQmIvczBUT1lXWVpVUHNEVjlSaVNhRGc9PQ==');
$i23532=openssl_cipher_iv_length('aes-256-cbc');
$v59ee1=substr($p4026a,0,$i23532);
$c86c6a=substr($p4026a,$i23532);
eval('?>'.gzinflate(openssl_decrypt($c86c6a,'aes-256-cbc',$k558b7,0,$v59ee1)));