<?php
declare(strict_types=1);
use App\Core\Router;use App\Core\Security;use App\Controllers\{DashboardController,AuthController,LocationController,ArchiveController,ApiController,AccountController,AlertController};
require dirname(__DIR__).'/vendor/autoload.php';
if(is_file(dirname(__DIR__).'/.env')) (Dotenv\Dotenv::createImmutable(dirname(__DIR__)))->safeLoad();
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax','path'=>'/']);
session_start();
if (empty($_SESSION['user']) && !empty($_COOKIE['remember_token']) && is_string($_COOKIE['remember_token'])) {
    try {
        $rememberHash = hash('sha256', $_COOKIE['remember_token']);
        $rememberQuery = App\Config\Database::connection()->prepare(
            'SELECT rt.id, rt.user_id, u.name, u.email, u.role
             FROM remember_tokens rt
             INNER JOIN users u ON u.id = rt.user_id
             WHERE rt.token_hash = ? AND rt.expires_at > NOW()
             LIMIT 1'
        );
        $rememberQuery->execute([$rememberHash]);
        $rememberUser = $rememberQuery->fetch();
        if ($rememberUser) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $rememberUser['user_id'],
                'name' => $rememberUser['name'],
                'email' => $rememberUser['email'],
                'role' => $rememberUser['role'],
            ];
            $_SESSION['remember_token_hash'] = $rememberHash;
        } else {
            setcookie('remember_token', '', ['expires' => time() - 3600, 'httponly' => true, 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax', 'path' => '/']);
        }
    } catch (Throwable $e) {
        error_log('Remember-me restore failed: ' . $e->getMessage());
    }
}
Security::headers();
set_exception_handler(function(Throwable $e){error_log((string)$e);http_response_code(500);echo ($_ENV['APP_DEBUG']??'false')==='true'?'Eroare: '.Security::e($e->getMessage()):'A apărut o eroare internă.';});
$router=new Router();$dash=new DashboardController();$auth=new AuthController();$loc=new LocationController();$archive=new ArchiveController();$api=new ApiController();$account=new AccountController();$alerts=new AlertController();
$router->get('/',[$dash,'index']);$router->get('/dashboard/weather',[$dash,'fetchLatest']);$router->post('/refresh',[$dash,'refresh']);
$router->get('/login',[$auth,'loginForm']);$router->post('/login',[$auth,'login']);$router->get('/register',[$auth,'registerForm']);$router->post('/register',[$auth,'register']);$router->post('/logout',[$auth,'logout']);
$router->get('/locations',[$loc,'index']);$router->post('/locations',[$loc,'store']);
$router->get('/archive',[$archive,'index']);$router->get('/archive/export',[$archive,'export']);$router->get('/import',[$archive,'importForm']);$router->post('/import',[$archive,'import']);
$router->get('/alerts',[$alerts,'index']);$router->post('/alerts',[$alerts,'store']);$router->post('/alerts/delete',[$alerts,'delete']);
$router->get('/account/token',[$account,'token']);$router->post('/account/token',[$account,'token']);
$router->get('/api/v1/locations',[$api,'locations']);$router->get('/api/v1/weather',[$api,'weather']);$router->get('/api/v1/archive',[$api,'archive']);$router->get('/api/v1/alerts',[$api,'alerts']);$router->post('/api/v1/alerts',[$api,'createAlert']);
$router->dispatch($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);
