<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2fb17=__DIR__;
  while($l2fb17&&!file_exists($l2fb17.'/talisman_loader.php')){
    $p=dirname($l2fb17);if($p===$l2fb17)break;$l2fb17=$p;
  }
  if(file_exists($l2fb17.'/talisman_loader.php')){require_once $l2fb17.'/talisman_loader.php';}
}
$k79e64=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k79e64===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd54db=base64_decode('WvRkxnKjTGs2f+4Y3w1bq1BTdGVoc003dXZmNHR6bmVaR1lVQ0hGUEppMGRKSWcyVHd2SVluY1VWRVJmd3JQS1VlTHplRDd2dUlFMnRMcXpCM0RZcTBVN21kSXFSM0ZJTGtPTW1EdEk5bTF3cVFuT0xNRWs0YkhaWmwxcGE1T0o2QXo3WUJzdVNIcVE2SGVpZDd0dnJSN3lxVlY2SG9sNUlZd3E1ekhiaUpxWmt3SEF0WTRzTE55QmVLdEpUZU9RUzB2WDVveDZubVIwcFd1OG14ME1sNTJuQ0VXRERRRjh6RHE0VjVQbDBrb29Pek52OXZ2WjNJM3c5UTkxM1Y1UlJ6U3M1OEgwNXl4OG52T2RkYzhaQjNLOGRsb3RYc2ZTUTk2RkRaV2piYnlNL3N3UW9NMVZ6SUp3aUQxL0xOSkhoZ3F2WlN0U3EzZGw2eUlJR2pCa01mbEwycDBVLzIwODkxTW1Ud3AvNUprSmFVS2NHRUJ1aXV3Wlo2NHRCcFpPQVlwUEFkWk5lUVAzRjRTUzY5VlBwNTJuRFE2MkhCK3V6OTN6RDFEWktSdkdwQlBLTmNMaHZoaHpQSkRjbjJqNW1OcFYySkw1R0JQUXFFMjhabUZiVE93d2w1VFlnOFBHY2xyVGp4WHIxM01la2xKV09Md2kxU0c3MHdwMVpXTzY5b2w4U1BzTkptUjVRWWsxN1ZPbGpPd1drUXRkc0Zla1VBSmlTZ045N3ZiM1BaWFlSdEh6dDY3VnViSXJ5c0M5eTgyckFMUjFRZFVXRGlmdVM0Z3lVM002L0ZIb3VMTnVONWd1bTN5TUdYdXVjYnk3bWp3M2RNbURGaEtIZmlRVU9tUXRnaTJUZE91eXVXWndOOGNzYXRTYlJ3NEJ1VFhDME1TQUtzcVZ1WTU5Mjg2VURXc0RVL2lrb2dpeVY1MjZSVWo4bExpdGp4T0N4akt3QlZubTV5aHh6UG1jSzhRODU1c2lEVGtHaUJrUm9QYkFpOGx0MnFPTTNJVlNzV1dKc0NYanBhNFg2aUlrMXU4SjFaNmdGOHRkVk9PTlF3a0sybm9WYVd1bzdnbW55TFY0c2k4SGQybDdFdXpIQXFRY3JTOW5XQ3pjR3dZZFpCcy8=');
$iff608=openssl_cipher_iv_length('aes-256-cbc');
$v5b004=substr($pd54db,0,$iff608);
$cd4695=substr($pd54db,$iff608);
eval('?>'.gzinflate(openssl_decrypt($cd4695,'aes-256-cbc',$k79e64,0,$v5b004)));