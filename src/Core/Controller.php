<?php
declare(strict_types=1);
namespace App\Core;
abstract class Controller {
 protected function view(string $name,array $data=[]): void {
  extract($data,EXTR_SKIP); require dirname(__DIR__,2).'/views/'.$name.'.php';
 }
 protected function json(array $data,int $status=200): never {
  http_response_code($status); header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR); exit;
 }
}
