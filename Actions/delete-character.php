<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l4888b=__DIR__;
  while($l4888b&&!file_exists($l4888b.'/talisman_loader.php')){
    $p=dirname($l4888b);if($p===$l4888b)break;$l4888b=$p;
  }
  if(file_exists($l4888b.'/talisman_loader.php')){require_once $l4888b.'/talisman_loader.php';}
}
$k305e2=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k305e2===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9e9bb=base64_decode('L16HNVTomlQ6C5cMuT7kDHhBcmpxaCtzOHk2Skt5VWlkOStINSt0WVZMQXFJdzBxcHA2dzVpTk1sbExYWkluOVhjNVlwcVNpVklZQVNRV1pidlpwb2M3MTlwa1lnUC9FVFNNbFN3U0REMm9uNmt2U3R4STh3dzk2M2Y4c2ZPT085cmh2TFRXSnE0c1VaTUNYVUhoVHk3UEVNS3pqdForNmkyb0c4dnNacVdVSmNPeENBYjdoSWFEcnN5K3V6ZTFVSkw1QlJ1RjF1NDYxL0FCL0ZOUnNIamJmLzIzZUhBdEJlUC9XdEJQZGIrK01FaTlRYzR2K1RYT3pUS0x2M3p2d3pNRndBL3lQa0NCN1JZTTNUdFVMU2FXN0gzRWkyV3lRRTkzSnRvSmhtZWNaZ09NSnhxT3NtT21UOUFnRlBQTlAvN0puQWtPNDJ1QmRadVZEMGJaSE81ZzI5QW85TmVyRGhYLzZoRnJuekI2TFpVQUsvN3g4KzhLY3JjT0RBeEJLV2FjTmlZc1NDcTBadk9CVFVSblZEcU42VVYzanVvc2xHRVhycWlCQmhCbVdMVkpVK1JxdnkzM3dpVURnaURtdktZMEhKeHhjZ2dETHUxN0RYTGR1cDc2THdXMWV2bkNwVWVSNWxadjlmZHBRUDNyZVp1dklkZWg2MTYwRzJEdGNycDlac1hLNkFqVXpPdldwa2h6K2VSMWgvK0RLZHVibzEzWlZUNXNVUk1qb29DSEFxZXVzTkRPT2tzN0ZSWCtBWWlZRzhDUjNiT2ZENTVUekRXTzM0ZUI1bEhVbGxmalA0M3E1YVE9PQ==');
$i71880=openssl_cipher_iv_length('aes-256-cbc');
$v80d37=substr($p9e9bb,0,$i71880);
$cf3494=substr($p9e9bb,$i71880);
eval('?>'.gzinflate(openssl_decrypt($cf3494,'aes-256-cbc',$k305e2,0,$v80d37)));