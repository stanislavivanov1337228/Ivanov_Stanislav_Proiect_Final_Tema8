<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;use App\Config\Database;use App\Repositories\WeatherRepository;use App\Repositories\LocationRepository;
final class ArchiveController extends Controller {
 public function index(): void {$db=Database::connection();$id=(int)($_GET['location_id']??1);$this->view('archive',['locations'=>(new LocationRepository($db))->all(),'rows'=>(new WeatherRepository($db))->archive($id),'locationId'=>$id]);}
 public function export(): void {
  $id=(int)($_GET['location_id']??1);$rows=(new WeatherRepository(Database::connection()))->history($id,1000);
  header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="arhiva_meteo.csv"');
  $out=fopen('php://output','w');fputcsv($out,['data','temperatura','umiditate','presiune','vant','precipitatii','punct_roua'],';');
  foreach($rows as $r) fputcsv($out,[$r['observed_at'],$r['temperature'],$r['humidity'],$r['pressure'],$r['wind_speed'],$r['precipitation'],$r['dew_point']],';');fclose($out);exit;
 }
 public function importForm(): void {$this->view('import',['csrf'=>\App\Core\Security::csrfToken()]);}
 public function import(): void {
  \App\Core\Security::verifyCsrf();
  if(!isset($_FILES['file'])||$_FILES['file']['error']!==UPLOAD_ERR_OK||$_FILES['file']['size']>2*1024*1024){$_SESSION['flash']='Fișier invalid sau prea mare (maxim 2 MB).';header('Location: /import');exit;}
  $finfo=new \finfo(FILEINFO_MIME_TYPE);if(!in_array($finfo->file($_FILES['file']['tmp_name']),['text/plain','text/csv','application/vnd.ms-excel'],true)){$_SESSION['flash']='Tip MIME nepermis.';header('Location: /import');exit;}
  $db=Database::connection();$locationId=(int)($_POST['location_id']??0);$h=fopen($_FILES['file']['tmp_name'],'r');$db->beginTransaction();
  try{$repo=new WeatherRepository($db);$header=fgetcsv($h,0,';');while(($r=fgetcsv($h,0,';'))!==false){if(count($r)<7)continue;$repo->save(['location_id'=>$locationId,'observed_at'=>$r[0],'temperature'=>(float)$r[1],'feels_like'=>(float)$r[1],'humidity'=>(int)$r[2],'pressure'=>(float)$r[3],'wind_speed'=>(float)$r[4],'wind_direction'=>0,'precipitation'=>(float)$r[5],'dew_point'=>(float)$r[6]]);}$db->commit();$_SESSION['flash']='Import realizat.';}catch(\Throwable $e){$db->rollBack();error_log($e);$_SESSION['flash']='Import eșuat.';}finally{if(is_resource($h))fclose($h);}
  header('Location: /archive?location_id='.$locationId);exit;
 }
}
