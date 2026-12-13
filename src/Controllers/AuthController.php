<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Security;
use App\Config\Database;
final class AuthController extends Controller {
 public function loginForm(): void {$this->view('auth/login',['csrf'=>Security::csrfToken()]);}
 public function login(): void {
  Security::verifyCsrf();$email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$pass=(string)($_POST['password']??'');
  if(!$email||RateLimiter::blocked('login:'.($_SERVER['REMOTE_ADDR']??'unknown').':'.$email)){$_SESSION['flash']='Date incorecte sau prea multe încercări.';header('Location: /login');exit;}
  $s=Database::connection()->prepare('SELECT * FROM users WHERE email=?');$s->execute([$email]);$u=$s->fetch();
  if(!$u||!password_verify($pass,$u['password'])){error_log('Autentificare eșuată pentru '.$email);$_SESSION['flash']='Date incorecte.';header('Location: /login');exit;}
  session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
  if(isset($_POST['remember'])){$token=bin2hex(random_bytes(32));$hash=hash('sha256',$token);$expires=date('Y-m-d H:i:s',time()+60*60*24*30);
   $db=Database::connection();$db->prepare('INSERT INTO remember_tokens(user_id,token_hash,expires_at) VALUES(?,?,?)')->execute([$u['id'],$hash,$expires]);
   $_SESSION['remember_token_hash']=$hash;
   setcookie('remember_token',$token,['expires'=>time()+60*60*24*30,'httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax','path'=>'/']);}
  header('Location: /');exit;
 }
 public function registerForm(): void {$this->view('auth/register',['csrf'=>Security::csrfToken()]);}
 public function register(): void {
  Security::verifyCsrf();$name=trim((string)($_POST['name']??''));$email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$pass=(string)($_POST['password']??'');
  if(mb_strlen($name)<2||!$email||strlen($pass)<10){$_SESSION['flash']='Completează corect câmpurile. Parola trebuie să aibă minimum 10 caractere.';header('Location: /register');exit;}
  $db=Database::connection();$s=$db->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),'user']);
  header('Location: /login');exit;
 }
 public function logout(): void {
  Security::verifyCsrf();
  $hash=$_SESSION['remember_token_hash']??null;
  if($hash){Database::connection()->prepare('DELETE FROM remember_tokens WHERE token_hash=?')->execute([$hash]);}
  $_SESSION=[];
  session_regenerate_id(true);
  setcookie('remember_token','',['expires'=>time()-3600,'httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax','path'=>'/']);
  header('Location: /login');exit;
 }
}
