<?php
declare(strict_types=1);
namespace App\Services;
use App\Domain\WeatherCalculator;
use App\Repositories\WeatherRepository;
use RuntimeException;
final class OpenMeteoService {
 public function __construct(private readonly WeatherRepository $weather){}
 public function fetchAndStore(array $location): array {
  $url='https://api.open-meteo.com/v1/forecast?latitude='.rawurlencode((string)$location['latitude']).'&longitude='.rawurlencode((string)$location['longitude']).'&current=temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,rain,showers,weather_code,pressure_msl,surface_pressure,wind_speed_10m,wind_direction_10m&timezone='.rawurlencode((string)$location['timezone']);
  $ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>12,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_USERAGENT=>'MeteoClima/1.0']);
  $body=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$error=curl_error($ch);curl_close($ch);
  if($body===false||$status!==200) throw new RuntimeException('Open-Meteo indisponibil: '.$error.' (HTTP '.$status.').');
  $data=json_decode($body,true,512,JSON_THROW_ON_ERROR);$c=$data['current']??[];
  if(!isset($c['temperature_2m'],$c['relative_humidity_2m'],$c['time'])) throw new RuntimeException('Răspuns meteo incomplet.');
  $temp=(float)$c['temperature_2m'];$humidity=(float)$c['relative_humidity_2m'];$wind=(float)($c['wind_speed_10m']??0);
  $row=['location_id'=>(int)$location['id'],'observed_at'=>str_replace('T',' ',$c['time']).':00','temperature'=>$temp,
   'feels_like'=>(float)($c['apparent_temperature']??WeatherCalculator::feelsLike($temp,$humidity,$wind)),
   'humidity'=>(int)$humidity,'pressure'=>(float)($c['pressure_msl']??0),'wind_speed'=>$wind,
   'wind_direction'=>(int)($c['wind_direction_10m']??0),'precipitation'=>(float)($c['precipitation']??0),
   'dew_point'=>WeatherCalculator::dewPoint($temp,$humidity)];
  $this->weather->save($row);$this->weather->aggregateDaily((int)$location['id'],substr($row['observed_at'],0,10));
  return $row;
 }
}
