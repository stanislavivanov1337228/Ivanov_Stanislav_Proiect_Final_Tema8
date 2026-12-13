<?php
declare(strict_types=1);
namespace App\Repositories;
use PDO;
use App\Contracts\RepositoryInterface;
final class LocationRepository implements RepositoryInterface {
 public function __construct(private readonly PDO $db){}
 public function find(int $id): ?array {$s=$this->db->prepare('SELECT * FROM locations WHERE id=?');$s->execute([$id]);return $s->fetch()?:null;}
 public function all(): array {return $this->db->query('SELECT l.*,COUNT(w.id) readings_count FROM locations l LEFT JOIN weather_readings w ON w.location_id=l.id GROUP BY l.id ORDER BY l.name')->fetchAll();}
 public function create(array $d): int {
  $s=$this->db->prepare('INSERT INTO locations(name,country,latitude,longitude,timezone,created_by) VALUES(?,?,?,?,?,?)');
  $s->execute([$d['name'],$d['country'],$d['latitude'],$d['longitude'],$d['timezone'],$d['created_by']]);
  return (int)$this->db->lastInsertId();
 }
 public function attachToUser(int $userId,int $locationId,bool $favorite=false): void {
  $s=$this->db->prepare('INSERT IGNORE INTO user_locations(user_id,location_id,is_favorite) VALUES(?,?,?)');
  $s->execute([$userId,$locationId,$favorite?1:0]);
 }
 public function delete(int $id): void {$s=$this->db->prepare('DELETE FROM locations WHERE id=?');$s->execute([$id]);}
}
