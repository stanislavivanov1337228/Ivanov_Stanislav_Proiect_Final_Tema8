<?php
declare(strict_types=1);
namespace App\Config;
use PDO;
use PDOException;
final class Database {
 public static function connection(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;
  $host=$_ENV['DB_HOST'] ?? '127.0.0.1'; $port=$_ENV['DB_PORT'] ?? '3306';
  $db=$_ENV['DB_NAME'] ?? 'meteoclima'; $user=$_ENV['DB_USER'] ?? 'root'; $pass=$_ENV['DB_PASS'] ?? '';
  $pdo=new PDO("mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",$user,$pass,[
   PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
   PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
   PDO::ATTR_EMULATE_PREPARES=>false
  ]);
  return $pdo;
 }
}
