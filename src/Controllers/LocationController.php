<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;use App\Core\Security;use App\Config\Database;use App\Repositories\LocationRepository;
final class LocationController extends Controller {
 public function index(): void {$this->view('locations/index',['locations'=>(new LocationRepository(Database::connection()))->all(),'csrf'=>Security::csrfToken()]);}
 public function store(): void {
  Security::verifyCsrf();$name=trim((string)($_POST['name']??''));$lat=filter_var($_POST['latitude']??null,FILTER_VALIDATE_FLOAT);$lon=filter_var($_POST['longitude']??null,FILTER_VALIDATE_FLOAT);
  if($name===''||$lat===false||$lon===false||$lat < -90||$lat>90||$lon < -180||$lon>180){$_SESSION['flash']='Datele localității sunt invalide.';header('Location: /locations');exit;}
  (new LocationRepository(Database::connection()))->create(['name'=>$name,'country'=>trim((string)($_POST['country']??'Moldova')),'latitude'=>$lat,'longitude'=>$lon,'timezone'=>'Europe/Chisinau','created_by'=>$_SESSION['user']['id']??null]);
  header('Location: /locations');exit;
 }
}
