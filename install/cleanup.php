<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lefdba=__DIR__;
  while($lefdba&&!file_exists($lefdba.'/talisman_loader.php')){
    $p=dirname($lefdba);if($p===$lefdba)break;$lefdba=$p;
  }
  if(file_exists($lefdba.'/talisman_loader.php')){require_once $lefdba.'/talisman_loader.php';}
}
$kac08c=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kac08c===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4d79a=base64_decode('3+2yjwps309+XPIgAH/CqVNiaEJkcnpCNE52VUExYmZBVkJhWE9vckZwUFJ1TkVqSW5pNFJvdlk5QXUrMHY3aXpLWk5HRE9WOFlkU2RDRUM2ZDZIV0FsN2l0MnphejFZTWV2VzBrN1N5dkFueUhraTFweVhtaUNhZ0RiNTZXUUovcDh6b2tIeHhLTzMxb3JRYnBqcVAwK3pnV01WMHljWWJnVHdjeGVuK3pqQVV1Q281SzJ5QzJ2T3hQMlJHbS83TXZLa1Vxc090SnZXcGNLZ0l1U002andGaHZUbG15b0I2Sjg5aFpLcTlFYXNJak83Y3R6RGVKLzhQdWlBRjJKVlM1bEMwWWFHZzdHNk5uVDlTTHNNUHJMNjRsclZaRFBUL1RHQjFVOEV1VVQ2bGZVMDlHcXZ3LzViRjErcUsrVVQzNnVFSXcyQnplUmg3dUFlVWNFWW4reVN6SVA3UGs4QnJGM3d2dXNxSStDeUZzZkk2NEtEbXZmWHF5QTVSSHNiR05iZ0tQazh5WkpTaG9RM082MEh6cWFVSElBNDQ5eFVQWmZIMWhka0FuZE9OVEJFWEpyWFZBOHJaRHJXclpPV0h6QU51blVEbGFOUkp6bEpPb1pPNC9jRHdBRUttbU5aM2RsRHl0T1ZkYWdjQ2kyV2Yya1BZbjNOREZCYzR2aEJZSkhIR1M0VFIybWxaNmc2cGF0SlJ2b3NRZlRwSTdIMFZ1L2tadG5oT0pzc2w3dlNaYURuckN0R1NwOWNkTkhyWGhKbURHblI2cDB6R0lzbTRPSHNkdytkcjc1aVVERkJxUUJGSElBV1RNemxVcXZKaGdBQ3F1aWpCd3dmMnl4M1l3TmVscW5HcjNneTZOZEgrV1NqTVVpWjVDZ1c0cEdOTjNRa05vaTU4MnFRK3ZVUzR2a0VIcWpMTHBNdTRKZGEydlZsQklKMjN1UkcxdXZ6K3pnd3Z4TTJnRm1RTURzRDdMVjZuMk04Y1hva05RYXZHN1NJOFM4T0hJK2lUNk1hck1wUVBGUE1FSGhrbUxyag==');
$ieb2d8=openssl_cipher_iv_length('aes-256-cbc');
$v5fbb2=substr($p4d79a,0,$ieb2d8);
$c3fa78=substr($p4d79a,$ieb2d8);
eval('?>'.gzinflate(openssl_decrypt($c3fa78,'aes-256-cbc',$kac08c,0,$v5fbb2)));