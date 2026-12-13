<?php
declare(strict_types=1);
namespace App\Domain;
final class WeatherCalculator {
 public static function dewPoint(float $temperature,float $humidity): float {
  if($humidity<=0||$humidity>100) throw new \InvalidArgumentException('Umiditatea trebuie să fie între 1 și 100%.');
  $a=17.625;$b=243.04;$gamma=log($humidity/100)+($a*$temperature)/($b+$temperature);
  return round(($b*$gamma)/($a-$gamma),2);
 }
 public static function feelsLike(float $temperature,float $humidity,float $windKmh): float {
  // Wind chill pentru frig; heat index aproximativ pentru temperaturi ridicate.
  if($temperature<=10 && $windKmh>4.8){
   return round(13.12+0.6215*$temperature-11.37*pow($windKmh,0.16)+0.3965*$temperature*pow($windKmh,0.16),2);
  }
  if($temperature>=27 && $humidity>=40){
   $t=$temperature;$r=$humidity;
   return round(-8.784695+1.61139411*$t+2.338549*$r-0.14611605*$t*$r-0.012308094*pow($t,2)-0.016424828*pow($r,2)+0.002211732*pow($t,2)*$r+0.00072546*$t*pow($r,2)-0.000003582*pow($t,2)*pow($r,2),2);
  }
  return round($temperature,2);
 }
 public static function compareWithNormal(float $actual,float $normal): array {
  $difference=round($actual-$normal,2);
  return ['difference'=>$difference,'status'=>$difference>0?'peste normă':($difference<0?'sub normă':'în limitele normei')];
 }
 public static function hasOutOfRangeHumidity(array $readings): bool {
  return array_any($readings, static fn(array $reading): bool =>
   isset($reading['humidity']) && ((float)$reading['humidity'] < 0 || (float)$reading['humidity'] > 100)
  );
 }
 public static function monthlyAggregate(array $values): array {
  if($values===[]) throw new \InvalidArgumentException('Lista de valori este goală.');
  return ['min'=>min($values),'max'=>max($values),'avg'=>round(array_sum($values)/count($values),2),'count'=>count($values)];
 }
}
