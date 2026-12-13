<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Config\Database;
use App\Core\Controller;
use App\Core\Security;
final class AlertController extends Controller
{
    public function index(): void
    {
        $this->requireUser();
        $db = Database::connection();
        $statement = $db->prepare('SELECT a.*, l.name AS location FROM alerts a INNER JOIN locations l ON l.id=a.location_id WHERE a.user_id=? ORDER BY a.created_at DESC');
        $statement->execute([$_SESSION['user']['id']]);
        $locations = $db->query('SELECT id,name FROM locations ORDER BY name')->fetchAll();
        $this->view('alerts/index', ['alerts'=>$statement->fetchAll(),'locations'=>$locations,'csrf'=>Security::csrfToken()]);
    }
    public function store(): void
    {
        $this->requireUser(); Security::verifyCsrf();
        $locationId=filter_var($_POST['location_id']??null,FILTER_VALIDATE_INT);
        $metric=(string)($_POST['metric']??''); $operator=(string)($_POST['operator']??'');
        $threshold=filter_var($_POST['threshold']??null,FILTER_VALIDATE_FLOAT);
        if(!$locationId||$locationId<1||!in_array($metric,['temperature','humidity','wind_speed','precipitation'],true)||!in_array($operator,['>','>=','<','<=','='],true)||$threshold===false){
            $_SESSION['flash']='Datele alertei sunt invalide.';header('Location: /alerts');exit;
        }
        $db=Database::connection();$check=$db->prepare('SELECT 1 FROM locations WHERE id=?');$check->execute([$locationId]);
        if(!$check->fetchColumn()){$_SESSION['flash']='Localitatea selectată nu există.';header('Location: /alerts');exit;}
        $insert=$db->prepare('INSERT INTO alerts(user_id,location_id,metric,operator,threshold) VALUES(?,?,?,?,?)');
        $insert->execute([$_SESSION['user']['id'],$locationId,$metric,$operator,$threshold]);
        $_SESSION['flash']='Alerta a fost creată.';header('Location: /alerts');exit;
    }
    public function delete(): void
    {
        $this->requireUser();Security::verifyCsrf();$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
        if(!$id||$id<1){$_SESSION['flash']='Identificator de alertă invalid.';header('Location: /alerts');exit;}
        $delete=Database::connection()->prepare('DELETE FROM alerts WHERE id=? AND user_id=?');
        $delete->execute([$id,$_SESSION['user']['id']]);
        $_SESSION['flash']=$delete->rowCount()?'Alerta a fost ștearsă.':'Alerta nu a fost găsită.';
        header('Location: /alerts');exit;
    }
    private function requireUser(): void
    {
        if(empty($_SESSION['user'])){header('Location: /login');exit;}
    }
}
