<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lcb8bc=__DIR__;
  while($lcb8bc&&!file_exists($lcb8bc.'/talisman_loader.php')){
    $p=dirname($lcb8bc);if($p===$lcb8bc)break;$lcb8bc=$p;
  }
  if(file_exists($lcb8bc.'/talisman_loader.php')){require_once $lcb8bc.'/talisman_loader.php';}
}
$k6d29d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k6d29d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p83883=base64_decode('OPjQPd8KgVjoCbJoG/4ncS9EZFd5MjNNVmwyclNUL3c3enBtRVpXSlBZUHB2NHRMTmM4NkxrMHkybTFIYUxkY2JtbFZ4c09iMzY3MWpJRUIrc29xT1FaTVZHa2d1QlVtSWwrWlpFN2ZqRUcxTkhLZ3dlYldTWWxwMlJ0TGlGZXR1eGVRR2pvd3VwV0VheDJPRXQwdU1LSTV4dFVZN0ZncnNhalExRWVxRDdiSnhoYXlZN3Nhd0ovMDk1aHFVNFZ0eVp6QnMwbmhaVUlpSjNtUVZqdVFibk5Hd0wwWE04Y25WdmtMYzJ1OGVwMFZ2b2xyS1k2K1pBMkNJUDkweGdWVkl3aGgzelNhaWUreEpEellMdW54ektQck1zYW5mODkxZ0tHMnFBTi9Ec3dRUHIxVjFQeGZCdjhLM0I5bkJaSXRlZjRuNmN3VFRNb2JvaDkyaGU3VVFJMHVZN1RIbFF1MmVoM2VoK3ZJVnhqQkJQa0ZrTlRka204b0pMRFd6UDFrZlk1Um1YTVUwRTd0dldXNTdrK2g3MWoyYTU0YmtuVGNwRFFjZ3pOZlBscE80elovRXpWeHEycnh2T2tuVEVZcFBheU9icUZKYVZLc3BtUVRNWW5ib3BUdGFNblF0ckhKb1hJbnl2a2dYVEdHNUNnS0w0Z2FIekpNNVFqb1BURlBSbVQ1SVNYVDZoZVhDYk5zVURvSmM4VHBxU1VqT1F2Q1lQdk14TlRJZmZSUnRjWm4zTlhWbmovbksxYUp6MG9FbGNKdDNVTlgwdy9aY2dKaDhySmdMeXhBUVNVaHF2cy9IYXdKbFpKZ205cjRDV2RSUkFnOHRrMHM0Wmk3ektmaWFvS3Z2Tm5nbkJHZ0VpR2p0b0NBb3FEaHBuZ2ZFY1U1anNqdXdwU1drMFkzUjV2TDlaRDVBdHBmMWVvOVIzRmhBOW11bHpRYnRDc241cHprSm0wU1pPVE5LUEI4ZkFybGdlK1pSUXBFNjhrRWlYenkwL3E4NjBUNlZacnpZWXV5NnZBQ3B3bzQ4dThXTTJkazdwU3VOaTVDOENTN3pjcVl2K0N4YUNrWjlUc210SVcyZjY4NG9LN3lyaFNJOXNSYWtwOVN6WkxaNDVXZTJFVTAxdm9pazl6anZkWlU5ODFTOFN0a01BPT0=');
$i89fde=openssl_cipher_iv_length('aes-256-cbc');
$v02d37=substr($p83883,0,$i89fde);
$cebcbb=substr($p83883,$i89fde);
eval('?>'.gzinflate(openssl_decrypt($cebcbb,'aes-256-cbc',$k6d29d,0,$v02d37)));