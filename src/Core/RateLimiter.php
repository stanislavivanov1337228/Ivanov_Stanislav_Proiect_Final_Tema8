<?php
declare(strict_types=1);
namespace App\Core;
final class RateLimiter {
 public static function blocked(string $key,int $limit=5,int $window=900): bool {
  $file=sys_get_temp_dir().'/meteoclima_'.hash('sha256',$key).'.json';
  $data=is_file($file)?json_decode((string)file_get_contents($file),true):[];
  $now=time(); $data=array_values(array_filter($data,fn($t)=>$t>$now-$window));
  if(count($data)>=$limit){file_put_contents($file,json_encode($data));return true;}
  $data[]=$now;file_put_contents($file,json_encode($data),LOCK_EX);return false;
 }
}
