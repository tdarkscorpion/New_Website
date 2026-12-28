<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb0da7=__DIR__;
  while($lb0da7&&!file_exists($lb0da7.'/talisman_loader.php')){
    $p=dirname($lb0da7);if($p===$lb0da7)break;$lb0da7=$p;
  }
  if(file_exists($lb0da7.'/talisman_loader.php')){require_once $lb0da7.'/talisman_loader.php';}
}
$k27f17=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k27f17===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p76623=base64_decode('8BXVmUzvU6KnLE9qazMsxFpvK2RISXZyc0N6VGZ4VmhqQ1drWDVLd2JSQVhkVHh4YlUzemdGME9vY0toczJ6TmVrM3cwbW1PSEdMVFczczhWV0dManpGeUswRi9YTkxKWnFmcHpTYk0xekxKaVQxQS9nZEFBNHFtYktrK1Ryb2RJM1V0V3MyR2FYSFQxR3VWU2FwN0N4amlkcWlncWRBaWJ4ZGdoMktTa0JkNFA3K3ROb1NaZCtBbnlmM3dNWFdjNEJzd2Nya0phTmM1Kzkva1JNMkhoTXpFMVgvWGRweHhZTFZyOXlxQWZXL2hlTnUyZThRbmlSeXBseWVMZjVaNERuUW5kcmhFN2c3TVJjeVJtZ29hb0c1YS9tNWFYVU9mcXhuQXB4anFtM0ZJUXRzR0hDb1JmSkI1eVMrQzh1bzYzNU5mUmVRbnp4eXhCQytWdHFhdGIrM2dMM2ZhVk9EUkZURUJBTmx6cExmRys1djhJY0k2VVY2RlhVSDJiRTBieXRRS0dxamcwK3ZXVWhBeE12TnJWRXBxVzZtNUJBWVlieGJWcEw0SGUzbGIwd1YwRGpxMXlBMm5wTVcwMFVNY3pBOEV5WFRQQThpZ2VyakZNaWlZaVdFVTF0MjZsRnpTU09GMm1GdXJaYnBXNWRkUHNEbEtuWCtZekRoV1BtbzQ1NG9VV3hXeFJvZzdyY1RFdWx2V0N3bU5lQngxdDZhMXpTdG9VKzRsU3kreGRuQ3dlWE04Tk9HaStzdjdJbEQ1RlVzSExQdWcrL2RRVXE0MTBJUm9zYTJ2d2JsR3BPTFhxaGZTYU16TFlhVmMwdDZNNUJFa0piSWxuWXdwKzMzNjdzZys4MFNiWGxQSEtBd2tTZ3dUVlhMb1d5a1F2MEptNjZ3SU9jM0lmWG1IZ0xRNU96S1ZyUXZkWGtyOVN1bTBMWThvY3hFUU1YdXZFakd3bDVTcFUyOS9jNnRGMXFoT1MyeVhNamJZRm8vSE5NRWpoQ2N1UnJiZTJsaFBzSkhrdWY3bUU1aHNHSVk4WFYzbUVydWUwYWUyL3VjVTh6amltVjZWbVhNNDlzMlZ3bVM4OXZyNzhLSlRCZGMybjNiL0xPL09WQnkrYW1aN2FtLzlaUUhaUUhaOUxxNDA3ZTBVejZDcEswWGNneCt0TFZaR3lLWGNrZ3FCeHYvNjkzbHBYRzRqbXE0cjYvNDV3VTBhcnptbDUzRGFMb2IrWmNrUVNlM1JKQT09');
$i92c6b=openssl_cipher_iv_length('aes-256-cbc');
$v162b1=substr($p76623,0,$i92c6b);
$c8da93=substr($p76623,$i92c6b);
eval('?>'.gzinflate(openssl_decrypt($c8da93,'aes-256-cbc',$k27f17,0,$v162b1)));