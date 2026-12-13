<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Config\Database;
use App\Repositories\LocationRepository;
use App\Repositories\WeatherRepository;
use App\Services\OpenMeteoService;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $db = Database::connection();

        $locationRepository = new LocationRepository($db);
        $locations = $locationRepository->all();

        $selected = null;
        $reading = null;
        $history = [];

        $id = (int) ($_GET['location_id'] ?? ($locations[0]['id'] ?? 0));

        if ($id > 0) {
            $selected = $locationRepository->find($id);

            if ($selected) {
                $weatherRepository = new WeatherRepository($db);

                $reading = $weatherRepository->latest($id);
                $history = $weatherRepository->history($id, 24);
            }
        }

        $this->view('dashboard', [
            'locations' => $locations,
            'selected' => $selected,
            'reading' => $reading,
            'history' => $history,
            'csrf' => \App\Core\Security::csrfToken()
        ]);
    }


    public function fetchLatest(): never
    {
        if (empty($_SESSION['user'])) {
            $this->json(['error' => 'Autentificarea este necesară pentru această verificare.'], 401);
        }

        $id = filter_input(INPUT_GET, 'location_id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            $this->json(['error' => 'ID-ul localității este invalid.'], 422);
        }

        $location = (new LocationRepository(Database::connection()))->find($id);
        if (!$location) {
            $this->json(['error' => 'Localitatea solicitată nu există.'], 404);
        }

        $reading = (new WeatherRepository(Database::connection()))->latest($id);
        if (!$reading) {
            $this->json(['error' => 'Nu există încă date arhivate pentru această localitate. Actualizează datele meteo mai întâi.'], 404);
        }

        $this->json([
            'message' => 'Datele au fost preluate cu succes.',
            'location' => $location['name'],
            'data' => $reading,
        ]);
    }

    public function refresh(): void
    {
        \App\Core\Security::verifyCsrf();
        if (empty($_SESSION['user'])) {
            http_response_code(401);
            exit('Autentificare necesară.');
        }

        $id = (int) ($_POST['location_id'] ?? 0);

        $db = Database::connection();
        $locationRepository = new LocationRepository($db);
        $location = $locationRepository->find($id);

        if (!$location) {
            http_response_code(404);
            exit('Localitate inexistentă.');
        }

        try {
            $weatherRepository = new WeatherRepository($db);

            $row = (new OpenMeteoService($weatherRepository))
                ->fetchAndStore($location);

            (new \App\Services\AlertService($db))
                ->evaluate($id, $row);

            $_SESSION['flash'] = 'Datele meteo au fost actualizate cu succes.';

        } catch (\Throwable $e) {
            error_log(
                get_class($e) . ': ' . $e->getMessage() .
                ' in ' . $e->getFile() .
                ' on line ' . $e->getLine()
            );

            $_SESSION['flash'] = 'Nu s-au putut actualiza datele meteo: '
                . $e->getMessage();
        }

        header('Location: /?location_id=' . $id);
        exit;
    }
}
