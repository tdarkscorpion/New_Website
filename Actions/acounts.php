<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l24114=__DIR__;
  while($l24114&&!file_exists($l24114.'/talisman_loader.php')){
    $p=dirname($l24114);if($p===$l24114)break;$l24114=$p;
  }
  if(file_exists($l24114.'/talisman_loader.php')){require_once $l24114.'/talisman_loader.php';}
}
$k42f8f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k42f8f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pf05cc=base64_decode('jhkfoBc4VWB9ydRKNBJhGUliQTdGdEs5cVUwQzlRWVhRZVJhSkltVklIbFZZb2tBemc1bjZuZlhXQzl6VTEzWi8rR1dpZEI3YzJXZFlrZjdCOXRHanRSZVBWTWwzbGFzeFZMcXRjUmdBZjhwT2NJTVVuK2o0c1BuR0xOQUsyYmZxSXRuZXpid0tzdGJzZnlVZzJkYXJEMEtZM3JJTFErZ3h1cW1xaTBlYXA4WS9DSTM3UDZjOU5TYWFlUEhoZW93eU5rL1JWcmQrTkUwSi81dGY5RmxxdjI3QjJXd3p0K2tZRTN6VmpvZkZJRUxlRXhxRmdpcmlhNTVTcDNqMEFVWTFCM21MdFZzbUl4aVkzMGNaTi9xQ2FKVklMZU9Tcm5YWUdVTU1YTFNRZjA1am9QYkpUcGJWMG11SGhwWEdhMXEwVVJvR1VDeURPQTNnbmJYampCNWdkaDY2N0tCb1NXcWNTYnN4aG5xdmY3dDd5ckFSbndtTWkxSENYUHhLZTF3ZHkyY2lVdjNOOVRCTjJDVU1SMW44ZTdnTms4RmJiSThBMDRiRFBzdDMxeno2emkxdit5K1FFazBKaWZFK2RiOGhYWE14d3hmNEJicmNnalNHajBsSklwQ0o3ajNHRTVmcGtTYWtqdGtESWRHV0diQ2ZoblluVE9hdzlicHlPbTJmMVBNQVpmWW04dW9HUHptTzNsMlp2OW1BRXJmMkFqeTZOWWllQzZaOE1pY1RFMExzZU9CTlhIbU9lYkFCbFVlVUZoUXBEWmdDNjVxZHRPWlhmbk1hYm1YbFRXL3BSbDJ0Z1Z6d3BsWUk1SDNIM3o2UTZlVXRqRk85N1lJTkV0Zy9ZVEp5cnVGdVc5N3BLdEFRL3Y1YnBOOUt3aThqdWdJUjJ0dXlRPT0=');
$i40d6e=openssl_cipher_iv_length('aes-256-cbc');
$vd0c52=substr($pf05cc,0,$i40d6e);
$c72b79=substr($pf05cc,$i40d6e);
eval('?>'.gzinflate(openssl_decrypt($c72b79,'aes-256-cbc',$k42f8f,0,$vd0c52)));