<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;use App\Core\Security;use App\Config\Database;use App\Repositories\LocationRepository;
final class LocationController extends Controller {
 public function index(): void {$this->view('locations/index',['locations'=>(new LocationRepository(Database::connection()))->all(),'csrf'=>Security::csrfToken()]);}
 public function store(): void {
  Security::verifyCsrf();
  if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') { http_response_code(403); exit('Doar administratorul poate adăuga localități.'); }$name=trim((string)($_POST['name']??''));$lat=filter_var($_POST['latitude']??null,FILTER_VALIDATE_FLOAT);$lon=filter_var($_POST['longitude']??null,FILTER_VALIDATE_FLOAT);
  if($name===''||$lat===false||$lon===false||$lat < -90||$lat>90||$lon < -180||$lon>180){$_SESSION['flash']='Datele localității sunt invalide.';header('Location: /locations');exit;}
  $repository=new LocationRepository(Database::connection());
  $locationId=$repository->create(['name'=>$name,'country'=>trim((string)($_POST['country']??'Moldova')),'latitude'=>$lat,'longitude'=>$lon,'timezone'=>'Europe/Chisinau','created_by'=>$_SESSION['user']['id']]);
  $repository->attachToUser((int)$_SESSION['user']['id'],$locationId,true);
  header('Location: /locations');exit;
 }
}
