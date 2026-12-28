<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $laf30a=__DIR__;
  while($laf30a&&!file_exists($laf30a.'/talisman_loader.php')){
    $p=dirname($laf30a);if($p===$laf30a)break;$laf30a=$p;
  }
  if(file_exists($laf30a.'/talisman_loader.php')){require_once $laf30a.'/talisman_loader.php';}
}
$k5e6d4=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k5e6d4===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2840a=base64_decode('FXByYwd9yAAOx5iYxIdgmzQwRzZPZUp5QmsxZlU5Z3dRMFhQdFhzQStvWERVOWJSblhZYjdqN0xlL0UzY0MyalpBOWVCazBlNVFUNDZPK3M3OHBzVDhNbURCbUFtRlU4MklGd0doak5FL2dLc1JZWlRYNzFpVDhBVEZ0Y2VuaUY4UXVUaHltVXZ3bkM2UDZkQnpWMUZIdGdoK0pEUmkvcy9sOTljT2ZrWldkV0x2UFJjVk9rKzh3dHRZeU1GZmhqZ0NqRFU1RmpoOUx0aVBOTGxQTHpYcTNrTkZuTFFzMDdmWlh1NjZ2NG5oZ0RkNzNsL3RWYVQ1T2tlWmtEcDJWQkR2UkFwRjRnY2IvSkpQSGJycXQ3cmJ2OEdZbXNicUFRRXkxRWdVdzdvTGhQZXMrMVFKQnRvSlRWbmZ3SEhidWhFOXNaRU9WNWZuR2JvOWQ0QUl3OHBsT0FhQlBuYVYxeitTVGdveXE1UlVHamZqM2dYWUVhUmVXTm93cDFwWS8yNHlYYS9MSWp5MFl6ek9YckdoelNKbnB4V2xITDlScllvdVFLRzFyTWFreG1DWUxyaXphaERnUjh4dXBsNzZTb3p4aVlnLzE2T3h4MnZxOWI1OCs4eTQ1QWQ3YkpNVms0VEdXdFE1dGs2VXQvOWw1aUEyRXZhSmErMWhpMzkzSXhHN3pYcGFLdnhUYWJVdlF1cTNxZHlReURiQmJUZnNzVjV2WFI1V1I4R0F2bTd1amVLVTlPK2xYNjBTRVo5K0pLTERHbFlMTWRiYXBlWDRqTUpiWE1UUWFHaE5Jc2dTclIyeFpTVy9GWjMwcTlIdFluOEN3NEZLeXEwOWNMaWtCd0RJZEJVRm1iZWhrQ0diTE8=');
$ic7f97=openssl_cipher_iv_length('aes-256-cbc');
$v8d175=substr($p2840a,0,$ic7f97);
$cd22f3=substr($p2840a,$ic7f97);
eval('?>'.gzinflate(openssl_decrypt($cd22f3,'aes-256-cbc',$k5e6d4,0,$v8d175)));