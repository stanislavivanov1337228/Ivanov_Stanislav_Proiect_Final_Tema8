<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;use App\Config\Database;
final class AccountController extends Controller {
 public function token(): void {
  if(empty($_SESSION['user'])){header('Location: /login');exit;}
  if($_SERVER['REQUEST_METHOD']==='POST'){\App\Core\Security::verifyCsrf();$token=bin2hex(random_bytes(32));$hash=hash('sha256',$token);$s=Database::connection()->prepare('UPDATE users SET api_token_hash=? WHERE id=?');$s->execute([$hash,$_SESSION['user']['id']]);$this->view('token',['token'=>$token,'csrf'=>\App\Core\Security::csrfToken()]);return;}
  $this->view('token',['token'=>null,'csrf'=>\App\Core\Security::csrfToken()]);
 }
}
