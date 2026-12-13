<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;use App\Config\Database;use App\Repositories\LocationRepository;use App\Repositories\WeatherRepository;
final class ApiController extends Controller {
 private function authorize(): void {
  $header=$_SERVER['HTTP_AUTHORIZATION']??'';if(!preg_match('/Bearer\s+(.+)/i',$header,$m))$this->json(['error'=>'Token lipsă'],401);
  $hash=hash('sha256',trim($m[1]));$s=Database::connection()->prepare('SELECT id FROM users WHERE api_token_hash=?');$s->execute([$hash]);if(!$s->fetch())$this->json(['error'=>'Token invalid'],401);
 }
 public function locations(): never {$this->authorize();$this->json(['data'=>(new LocationRepository(Database::connection()))->all()]);}
 public function weather(): never {$this->authorize();$id=(int)($_GET['location_id']??0);$this->json(['data'=>(new WeatherRepository(Database::connection()))->latest($id)]);}
 public function archive(): never {$this->authorize();$id=(int)($_GET['location_id']??0);$this->json(['data'=>(new WeatherRepository(Database::connection()))->archive($id)]);}
 public function alerts(): never {$this->authorize();$s=Database::connection()->query('SELECT a.*,l.name location FROM alerts a JOIN locations l ON l.id=a.location_id ORDER BY a.id DESC');$this->json(['data'=>$s->fetchAll()]);}
 public function createAlert(): never {
  $this->authorize();$d=json_decode((string)file_get_contents('php://input'),true);if(!is_array($d))$this->json(['error'=>'JSON invalid'],400);
  $metric=$d['metric']??'';$op=$d['operator']??'';$threshold=filter_var($d['threshold']??null,FILTER_VALIDATE_FLOAT);
  if(!in_array($metric,['temperature','humidity','wind_speed','precipitation'],true)||!in_array($op,['>','>=','<','<=','='],true)||$threshold===false)$this->json(['error'=>'Date invalide'],422);
  $s=Database::connection()->prepare('INSERT INTO alerts(user_id,location_id,metric,operator,threshold) VALUES(?,?,?,?,?)');$s->execute([1,(int)($d['location_id']??0),$metric,$op,$threshold]);$this->json(['message'=>'Alertă creată','id'=>(int)Database::connection()->lastInsertId()],201);
 }
}
