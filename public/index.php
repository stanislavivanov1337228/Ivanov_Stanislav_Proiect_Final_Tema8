<?php
declare(strict_types=1);
use App\Core\Router;use App\Core\Security;use App\Controllers\{DashboardController,AuthController,LocationController,ArchiveController,ApiController,AccountController};
require dirname(__DIR__).'/vendor/autoload.php';
if(is_file(dirname(__DIR__).'/.env')) (Dotenv\Dotenv::createImmutable(dirname(__DIR__)))->safeLoad();
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax','path'=>'/']);
session_start();Security::headers();
set_exception_handler(function(Throwable $e){error_log((string)$e);http_response_code(500);echo ($_ENV['APP_DEBUG']??'false')==='true'?'Eroare: '.Security::e($e->getMessage()):'A apărut o eroare internă.';});
$router=new Router();$dash=new DashboardController();$auth=new AuthController();$loc=new LocationController();$archive=new ArchiveController();$api=new ApiController();$account=new AccountController();
$router->get('/',[$dash,'index']);$router->post('/refresh',[$dash,'refresh']);
$router->get('/login',[$auth,'loginForm']);$router->post('/login',[$auth,'login']);$router->get('/register',[$auth,'registerForm']);$router->post('/register',[$auth,'register']);$router->post('/logout',[$auth,'logout']);
$router->get('/locations',[$loc,'index']);$router->post('/locations',[$loc,'store']);
$router->get('/archive',[$archive,'index']);$router->get('/archive/export',[$archive,'export']);$router->get('/import',[$archive,'importForm']);$router->post('/import',[$archive,'import']);
$router->get('/account/token',[$account,'token']);$router->post('/account/token',[$account,'token']);
$router->get('/api/v1/locations',[$api,'locations']);$router->get('/api/v1/weather',[$api,'weather']);$router->get('/api/v1/archive',[$api,'archive']);$router->get('/api/v1/alerts',[$api,'alerts']);$router->post('/api/v1/alerts',[$api,'createAlert']);
$router->dispatch($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);
