<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l529b4=__DIR__;
  while($l529b4&&!file_exists($l529b4.'/talisman_loader.php')){
    $p=dirname($l529b4);if($p===$l529b4)break;$l529b4=$p;
  }
  if(file_exists($l529b4.'/talisman_loader.php')){require_once $l529b4.'/talisman_loader.php';}
}
$k2d64e=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2d64e===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2f305=base64_decode('/qZHxLtbzSDltwUQj8S9KS9jYzhVb1FSdnNoYVZ2UjlsK093WnUxbXRFd2hBeWh3RGxFWXBRM3FiQmVpNFM3aGlycFVKSGMwMDQ4SzhpY0ZJSWZHKzViNHNweFUrLytnYWx4bTV2VzgxaStNN0NFZ1NCOWpSeE11Q1BhYVZWazhXSmhzVjVQcDFwMytIVWl5MTJHMlpoSUg1M3ZlaWtGaVczVnNYTi9UTEZvbUYyUXNOelcwK09aSDg1R1NQV2RzekJvTW5uR3haQkJ1TzQ1YXlHdGFPQnk0WUVsLytmTzJFLy9PU2ZHM2xqUlJJSmJlZ1FCTmR0aEJwS2lITWUrVjRiUlVOR2RjUDhqVCthYndHU3FEYWsvd1RRREszRVk0THREQUtWK2l5VlB5V1NLZTZBYWlHOFN4eXRnbFg2dHhXZmsvTnQ5RVk1VGN5dUNsdkNwTUg4TUttVFZrQzFtNk9wTE1SamhkdEF4QnZRYis2M1lZRnBDcDArOFNZa202VHQ2eXkzNVBkZkR2OXpiT2tnbXF0U1NUR3VYMG9aOCtDMG1wNWVTYU5zNWJZdlV6Zjk2UDZ4ZGN2WkV2MzNmdUJaVk41NU9nTkFQWnZZREhjNHppZ00rUkpIc3A2K1ExdU9HK0grWEl4S21KMjlMdVJWZ2hWL0tqMG9iUWJvNHVRTUtscytwdmYydmRLNlk1eU5DUkRJblN5YzdBVE1ZMmN0NEFzM2lyRFBaRllmdWJjU1B3THF3UnNlRDlYZFg5NGU0VTRCOFdGQmtYM2c4S2o2TjJMVzAzZnNuc2N6d1ZqbnM4U0N1SE9aRVN0OHA5OUZBR2d4WjdKdTg3Qmtkd25WVzEzN1ExMmJqMTI1eFpya3F5N1BPekg3QVZyTTFSZWRFc2d3PT0=');
$id112e=openssl_cipher_iv_length('aes-256-cbc');
$v5669f=substr($p2f305,0,$id112e);
$cb34ad=substr($p2f305,$id112e);
eval('?>'.gzinflate(openssl_decrypt($cb34ad,'aes-256-cbc',$k2d64e,0,$v5669f)));