<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc64ac=__DIR__;
  while($lc64ac&&!file_exists($lc64ac.'/talisman_loader.php')){
    $p=dirname($lc64ac);if($p===$lc64ac)break;$lc64ac=$p;
  }
  if(file_exists($lc64ac.'/talisman_loader.php')){require_once $lc64ac.'/talisman_loader.php';}
}
$k2f3e0=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2f3e0===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p56f1b=base64_decode('72WzxON+mvEghAxVjsi/N1hxNmUyVEQ4M25HQThNZ3IyaUJYOE9zdVpMcStqVmZQdHZIWXVOZlZnRS9tcGVoUlJoR01FMkNjT1lSZVVmM3hpeExUcjQrbFhZRTlsZEk5UTZUU0NITEx4S2xhMVBROEpCRXJLVWE1U09QU0lCZGJYckE2c25QZjE2VUZwejVoYTljb2hCb3BSN29UTlRQSEY1SXBVbTNKNGZZV3gyRFFPeFZzNFM1SUtzRjlXS1U2aVcxcmhTbXBXM1FZMG80cllKWEo4THZyTXF3YzFuT2JTYzRYUlhxZHA3eFFkcTNzMmdTb3poamc0Rm8zQklHTU92SDJUdUMvcDZPbk8rUUUveFVsQnZiOTl2YWUzVnVwWXBNOEx1Nk9FbGk1VjZCT2pXREN0MFgvakFrQ2NQUGlreFVIcjU5aGhjajR6MjFjUDVibTdiaFYxblZXVDkyQTZuMk1yUVpObjF4bnp6WVJaR0dNbktnNmlNYnN4Y2ZCdmV4VlpzRnd1UWQ3UlpNVkJ4bHAzeVY5RzVERFNwTW9PVFdHOEJES2ZqN1c5V0wwYlF4ZTBITmI1R0FtSWswOWlhdWlxbmxNZHE4bitOZjdudVdGL1pzMGJmVlRzOUs5T3I5Znltc0JyWGgrdWlqOWtsVVo3alZIMkZJU0FKLytCdWlUNGJHSjdGUlFqYXJHTTFwd01rUmpia2cwZkt5V0c3ZkRRMlJHTXRWaHBnUTdlM2FBMjNXUkJBUmR4ckowMXhkdFRBOUJVcFFLNGtqQ21KVHBzZlZLSlJPY20yTERQOUNQOXkvVUhXWXBVWGJKTk5LeDNCREZENjZhN0tjdVBhT0EveXVtN2tKN1p4R01lZEMxWEF1SitORnZnMWlnWjRDd2t2SU5WVzF6c3VDcXFIVXpxS0krQVE5ZjZyR2oyVmhFdktUL0RnTXZJa2c4SFk2dnIwdFVCdHdzQ0paYkVqdDRQcjliU0lZVDdrZEY0QzFVZVdJMlh5UnU3WHFON2hUcWFDTGwydjNZUVdJcTdzSWFFWWJkV2VPUnJhTE92anVvVzVCREVJN1FZaWRsR2V2Uk8xTHd1VjJrR2JCczh5c2ZzdUljWWRvbmovdWVTWEdHMnhpY21jSC9IWld1ZnowdExRPT0=');
$idc02d=openssl_cipher_iv_length('aes-256-cbc');
$vdea21=substr($p56f1b,0,$idc02d);
$c35dd6=substr($p56f1b,$idc02d);
eval('?>'.gzinflate(openssl_decrypt($c35dd6,'aes-256-cbc',$k2f3e0,0,$vdea21)));