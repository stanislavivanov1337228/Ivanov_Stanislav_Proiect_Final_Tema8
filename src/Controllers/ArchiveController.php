<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Config\Database;
use App\Core\Controller;
use App\Repositories\LocationRepository;
use App\Repositories\WeatherRepository;
final class ArchiveController extends Controller
{
    public function index(): void
    {
        $db=Database::connection();$id=max(1,(int)($_GET['location_id']??1));
        $page=max(1,(int)($_GET['page']??1));$perPage=20;
        $sort=(string)($_GET['sort']??'day_date');
        if(!in_array($sort,['day_date','temp_avg','temp_min','temp_max','precipitation_sum'],true))$sort='day_date';
        $weather=new WeatherRepository($db);$total=$weather->countArchive($id);$pages=max(1,(int)ceil($total/$perPage));
        $page=min($page,$pages);
        $this->view('archive',[
            'locations'=>(new LocationRepository($db))->all(),
            'rows'=>$weather->archive($id,$perPage,($page-1)*$perPage,$sort),
            'locationId'=>$id,'page'=>$page,'pages'=>$pages,'sort'=>$sort,'total'=>$total
        ]);
    }

    public function export(): never
    {
        $id=max(1,(int)($_GET['location_id']??1));
        $rows=(new WeatherRepository(Database::connection()))->history($id,1000);
        $format=(string)($_GET['format']??'csv');
        if($format==='json'){
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="arhiva_meteo.json"');
            echo json_encode(['location_id'=>$id,'readings'=>$rows],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
            exit;
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="arhiva_meteo.csv"');
        $out=fopen('php://output','w');
        fwrite($out,"\xEF\xBB\xBF");
        fputcsv($out,['data','temperatura','umiditate','presiune','vant','precipitatii','punct_roua'],';');
        foreach($rows as $row)fputcsv($out,[$row['observed_at'],$row['temperature'],$row['humidity'],$row['pressure'],$row['wind_speed'],$row['precipitation'],$row['dew_point']],';');
        fclose($out);exit;
    }

    public function importForm(): void
    {
        if(empty($_SESSION['user'])){header('Location: /login');exit;}
        $this->view('import',['csrf'=>\App\Core\Security::csrfToken(),'locations'=>(new LocationRepository(Database::connection()))->all()]);
    }

    public function import(): void
    {
        if(empty($_SESSION['user'])){header('Location: /login');exit;}
        \App\Core\Security::verifyCsrf();
        $file=$_FILES['file']??null;
        if(!$file||$file['error']!==UPLOAD_ERR_OK||$file['size']>2*1024*1024||!is_uploaded_file($file['tmp_name'])){
            $_SESSION['flash']='Fișier invalid sau prea mare (maximum 2 MB).';header('Location: /import');exit;
        }
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if(!in_array($mime,['text/plain','text/csv','application/vnd.ms-excel'],true)){
            $_SESSION['flash']='Tipul fișierului nu este permis.';header('Location: /import');exit;
        }

        $storage=dirname(__DIR__,2).'/storage/imports';
        if(!is_dir($storage)&&!mkdir($storage,0750,true)&&!is_dir($storage)){
            throw new \RuntimeException('Directorul privat de import nu poate fi creat.');
        }
        $stored=$storage.'/'.bin2hex(random_bytes(16)).'.csv';
        if(!move_uploaded_file($file['tmp_name'],$stored)){
            $_SESSION['flash']='Fișierul nu a putut fi salvat în zona privată.';header('Location: /import');exit;
        }

        $locationId=(int)($_POST['location_id']??0);$db=Database::connection();$handle=null;
        try{
            $check=$db->prepare('SELECT 1 FROM locations WHERE id=?');$check->execute([$locationId]);
            if(!$check->fetchColumn())throw new \RuntimeException('Localitatea selectată nu există.');
            $handle=fopen($stored,'r');if(!$handle)throw new \RuntimeException('Fișierul nu poate fi citit.');
            $db->beginTransaction();$repo=new WeatherRepository($db);fgetcsv($handle,0,';');
            $count=0;
            while(($row=fgetcsv($handle,0,';'))!==false){
                if(count($row)!==7)throw new \RuntimeException('Un rând CSV nu conține exact 7 coloane.');
                $date=\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$row[0]) ?: \DateTimeImmutable::createFromFormat('!Y-m-d H:i',$row[0]);
                if(!$date||!is_numeric($row[1])||!is_numeric($row[2])||$row[2]<0||$row[2]>100||!is_numeric($row[3])||!is_numeric($row[4])||!is_numeric($row[5])||!is_numeric($row[6])){
                    throw new \RuntimeException('Date invalide la import: verifică formatul datei și valorile numerice.');
                }
                $repo->save(['location_id'=>$locationId,'observed_at'=>$date->format('Y-m-d H:i:s'),'temperature'=>(float)$row[1],'feels_like'=>(float)$row[1],'humidity'=>(int)$row[2],'pressure'=>(float)$row[3],'wind_speed'=>(float)$row[4],'wind_direction'=>0,'precipitation'=>(float)$row[5],'dew_point'=>(float)$row[6]]);
                $count++;
            }
            $db->commit();$_SESSION['flash']="Import realizat: {$count} citiri procesate.";
        }catch(\Throwable $error){
            if($db->inTransaction())$db->rollBack();
            error_log('Import CSV: '.$error->getMessage());
            $_SESSION['flash']='Import eșuat: '.$error->getMessage();
        }finally{
            if(is_resource($handle))fclose($handle);
            if(is_file($stored))unlink($stored);
        }
        header('Location: /archive?location_id='.$locationId);exit;
    }
}
