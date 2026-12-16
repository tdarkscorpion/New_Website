<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l5144d=__DIR__;
  while($l5144d&&!file_exists($l5144d.'/talisman_loader.php')){
    $p=dirname($l5144d);if($p===$l5144d)break;$l5144d=$p;
  }
  if(file_exists($l5144d.'/talisman_loader.php')){require_once $l5144d.'/talisman_loader.php';}
}
$k308b4=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k308b4===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pfb894=base64_decode('5NNHFH9NGDtNCrjWEn9XODFvZ2JyTjlTUjRMVXZOVm1tS1JTL1MveXl0NnlJenp5Vnh2a0pjZWJIY3lPT0hsazlPNzB4VGd5c2JnaDEzdG1kUmM2S20wV2xXMk5FNnBsNldpM2ZvZmhCalp4THVLMFZ2bE5yQ2FHSENVT2NDRThhWEFsV1d6cWcySGducVhBeFUrUHI3QXpkaXI1TkVySE12czlFaEx3T2Vxa1RkMUpKOVZBN29GZ0ZrQWluc1pybXNkSGxiTVdZd0E4MEppN2QvM3NCdUJmYjJjRXVTU0dOVFB3NGhHNW1wdFJqQjV0TkdERE1zWGxJMnFaaUFIMnlaa2FtZnBkVWtpUytwdDFTakYwWDA2bmZ5RGxjVW1QVTVqWitRVm9rUWVrZnJRZVErUnFRUW5GQ20xTjFLd1dVNk5DVFROMnU1N0pYV3JXSTdtcEoxb2h3cWZFUDFJemozQWNtRVVUOVJwSFMvWEZReWxRUlUrMXBEWms4cVQ5VDdVSkoyNERkYzR1Z2tQb2dBelFhUjNhWjcvTmVmWmk5dXA3clVwRDlvZEZ2MkVUZ3JLU0RodjN4ZE1lVDFmZ2wyY1ZtSG4zR1A2NVZ2WEpObU1qWlEvWE8wVHlPaDBCMFNHblE2UmxVZld2bmxNMytOMjZISFZjL0p6NGlnKzUwL0pSSitxWjdUNjJBSG9aKzl6bFRTb3Axb0NLZkNjY1hkZnFRZWZlWnk3OTBGcFBrQWhGa004Q3BqdnQ2RjNDcEw5NkR3Z0VNMGNqdWxBcHk3UFRwem5pSllBMXpWb04wV3NETGpHYUxCU2Q4bXhuVGRxZWVlcDZ1Ymw2YlFEeVhoTUREQXdlUVArUGVXbFM=');
$i5aacf=openssl_cipher_iv_length('aes-256-cbc');
$v121dd=substr($pfb894,0,$i5aacf);
$c7f79b=substr($pfb894,$i5aacf);
eval('?>'.gzinflate(openssl_decrypt($c7f79b,'aes-256-cbc',$k308b4,0,$v121dd)));