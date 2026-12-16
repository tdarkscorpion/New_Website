<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb6d41=__DIR__;
  while($lb6d41&&!file_exists($lb6d41.'/talisman_loader.php')){
    $p=dirname($lb6d41);if($p===$lb6d41)break;$lb6d41=$p;
  }
  if(file_exists($lb6d41.'/talisman_loader.php')){require_once $lb6d41.'/talisman_loader.php';}
}
$k16859=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k16859===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p1e985=base64_decode('hnVddK6dFyNgAGxfDjiEH2NnRm02Y3p2SzBXVGNXM2lXcTdtQWQ4QWc1TllXWGQyUzk3aTQwcGUreWNGUWRkKzdlQjNiNjlON3lUMy9zT2FTMDFSWG1rbFducUNBUFZsM2VrSW14Znk0aFdvejVVaFhnMERDV2VnTEJDTXJiK1hrQUs1VmJqUzYyZkNwQmZkUER4aEdqeDBpbS9ReTBMaDhMMmVRcSs0dGJybXhuRCt1djd2SmthbFlUa1kxM2EzMTVXT2ZSSTBGd0pQL1hyaGozOUo3dWc1di9DUDFXVVFocGtLSXluY0NCNVhZUm9Dd2toU252MGFrYXlHOXBtdTdMdXNNVkY0U1Q4N3c5dVhoTWZrT09xZU83V0xhNFRsUGE1bWt3ZExENE1FVEpJMjUwbm9Vait4MUVtVWd2dTR6VXUxcmxaQW9uWUY0YWJ2N3VCaXdWNlJPZnhvMXk4UDJ5K0ZuRHlrQk5RaHlQMFNEaG5EM3cvZmZmTkk2OUdEaDZRSXZBSnlLdEl5bFA0WHRQVE9FdU1vbDFZL2lmblY2aSt5c2tocDlpSWJ0N2xoQkFoa0pYMkU5anA5dnRBeklYR05BWWxHb1FLMDd4QTdBdTljTmcxanNFaUk2Nmg5Smw3blF5RnRxUWxBT0hqVGpHT1NRZk5QY2pvNHJaWDdlTHdYVFpCR3lVMHBRVXA2bDdCdDMyZlB6Sk5BTWRGNXJpOEF5QkcvT3pXbTA1d1JrcDJyMWpNelM0MC9uT3F5U25pRGxVMmszUzFPcUQrclcxakZpSWJMT0JkdHlreE9HeVNWL2ZYaWdwWCtPYWlqd0tnTEVMK21VV2dQMkxMWU1YM3lDa24weHRwYmpsc0c=');
$i5597d=openssl_cipher_iv_length('aes-256-cbc');
$vf909d=substr($p1e985,0,$i5597d);
$cdbcfa=substr($p1e985,$i5597d);
eval('?>'.gzinflate(openssl_decrypt($cdbcfa,'aes-256-cbc',$k16859,0,$vf909d)));