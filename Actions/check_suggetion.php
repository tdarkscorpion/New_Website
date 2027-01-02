<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l22d79=__DIR__;
  while($l22d79&&!file_exists($l22d79.'/talisman_loader.php')){
    $p=dirname($l22d79);if($p===$l22d79)break;$l22d79=$p;
  }
  if(file_exists($l22d79.'/talisman_loader.php')){require_once $l22d79.'/talisman_loader.php';}
}
$k8fa22=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8fa22===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p832bd=base64_decode('5f+kQ5fmyOdm1NZRRR0n2XZSUGRLc2F4ditmK29iSUdYMUZkdWQ2SU9mWFgzMmozQW16L0JsR0cvTjNBSFZyM1N0bnprM2RnckhKV3h4N0lYSVpnVHJRUFVKWExqNE4wNEsrUUdPcjQydHd2NHhJek45UDBxNi9tNFZTb2JCZTdjaUd4ZFZCNG5mN0oyVjhORW5YdjlyN1ZRcllyWld6eEpCNTRoVVN5ZGc2dDBucXpjUHE0d2FiODBNaWR2VU84Q3RlMXZuR3Nsc3h1d1BqejJ2Z1VSRkJWeDVSaHg2ZTRCL3pZWHBQb3pqbjhiUDFDUDFZS1JYa3VzL2xvTko2MUVsNEdtZ25rTzNsekxyNDkvcWRzUlFDNWhtOGdYS0dTcG9zU1pkMjJPaXV3aDRvYW9nMkpjUXZ5bmhJMjNFU2l3bFl3RENka3I5TUExcm16RWthTHRnT0dwT0NhemxLOHhFY053djRlVmJySDRhTlZDTkpKYXdaZHU0WVQvMkRmSWw2djBTcmtITmVKSFNSMjlMdlBHeXRhaWVEL2l0Qkhac040UWw5SVdyMWhqWnlRUWZ6aW9lTzVoTnplR1JpQ0daNWtoRktXS2dTLzhUb3U4UWRyU3VBbzZtem03SFM1aGFyb2xEeGhSd2NwR2RTbEFmaC9jcXNXMzhBWEh4bDRTdExweU1LTE9rS1E5ZnNUTDVZTkRjR2FMWk9BSTVtS2tzZWlzU2ZuRDl5eHlud3ZTMGdVbUp5encrOE5qbWViUURGdWRwbE0vNW9mYi8yYU5ENHFhbmI2QWlITVQxUjJvVk9jd2Y0NklpQW5Ub0JXMFAxelluWDZyc09nQW8ycFdyU3FaOHFCWW9rb1VhTlE=');
$i1373b=openssl_cipher_iv_length('aes-256-cbc');
$v466dc=substr($p832bd,0,$i1373b);
$c984eb=substr($p832bd,$i1373b);
eval('?>'.gzinflate(openssl_decrypt($c984eb,'aes-256-cbc',$k8fa22,0,$v466dc)));