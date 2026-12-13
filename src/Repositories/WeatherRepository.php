<?php
declare(strict_types=1);
namespace App\Repositories;
use PDO;
final class WeatherRepository {
 public function __construct(private readonly PDO $db){}
 public function latest(int $locationId): ?array {$s=$this->db->prepare('SELECT * FROM weather_readings WHERE location_id=? ORDER BY observed_at DESC LIMIT 1');$s->execute([$locationId]);return $s->fetch()?:null;}
 public function history(int $locationId,int $limit=48): array {$s=$this->db->prepare('SELECT * FROM weather_readings WHERE location_id=? ORDER BY observed_at DESC LIMIT ?');$s->bindValue(1,$locationId,PDO::PARAM_INT);$s->bindValue(2,$limit,PDO::PARAM_INT);$s->execute();return $s->fetchAll();}
 public function save(array $r): void {
  $sql='INSERT INTO weather_readings(location_id,observed_at,temperature,feels_like,humidity,pressure,wind_speed,wind_direction,precipitation,dew_point) VALUES(:location_id,:observed_at,:temperature,:feels_like,:humidity,:pressure,:wind_speed,:wind_direction,:precipitation,:dew_point) ON DUPLICATE KEY UPDATE temperature=VALUES(temperature),feels_like=VALUES(feels_like),humidity=VALUES(humidity),pressure=VALUES(pressure),wind_speed=VALUES(wind_speed),precipitation=VALUES(precipitation),dew_point=VALUES(dew_point)';
  $s=$this->db->prepare($sql);$s->execute($r);
 }
 public function aggregateDaily(int $locationId,string $date): void {
  $s=$this->db->prepare("INSERT INTO daily_aggregates(location_id,day_date,temp_min,temp_max,temp_avg,humidity_avg,precipitation_sum,readings_count)
   SELECT location_id,DATE(observed_at),MIN(temperature),MAX(temperature),AVG(temperature),AVG(humidity),SUM(precipitation),COUNT(*) FROM weather_readings WHERE location_id=? AND DATE(observed_at)=? GROUP BY location_id,DATE(observed_at)
   ON DUPLICATE KEY UPDATE temp_min=VALUES(temp_min),temp_max=VALUES(temp_max),temp_avg=VALUES(temp_avg),humidity_avg=VALUES(humidity_avg),precipitation_sum=VALUES(precipitation_sum),readings_count=VALUES(readings_count)");
  $s->execute([$locationId,$date]);
 }
 public function archive(int $locationId): array {$s=$this->db->prepare('SELECT * FROM daily_aggregates WHERE location_id=? ORDER BY day_date DESC LIMIT 90');$s->execute([$locationId]);return $s->fetchAll();}
}
