<?php
declare(strict_types=1);
namespace App\Core;
final class Router {
 private array $routes=[];
 public function get(string $path, callable $handler): void {$this->add('GET',$path,$handler);}
 public function post(string $path, callable $handler): void {$this->add('POST',$path,$handler);}
 private function add(string $method,string $path,callable $handler): void {$this->routes[]=compact('method','path','handler');}
 public function dispatch(string $method,string $uri): void {
  $path=parse_url($uri,PHP_URL_PATH) ?: '/';
  foreach($this->routes as $route){
   $pattern=preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#','(?P<$1>[^/]+)',$route['path']);
   if($route['method']===$method && preg_match('#^'.$pattern.'$#',$path,$matches)){
    $params=array_filter($matches,'is_string',ARRAY_FILTER_USE_KEY);
    ($route['handler'])($params); return;
   }
  }
  http_response_code(404); echo 'Pagina nu a fost găsită.';
 }
}
