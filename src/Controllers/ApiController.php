<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\Core\Controller;
use App\Repositories\LocationRepository;
use App\Repositories\WeatherRepository;

final class ApiController extends Controller
{
    private function authorize(): int
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if ($header === '' && function_exists('getallheaders')) {
            $headers = getallheaders();
            $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }
        if (!preg_match('/^Bearer\s+([a-f0-9]{64})$/i', trim($header), $matches)) {
            $this->json(['error' => 'Token Bearer lipsă sau invalid.'], 401);
        }

        $hash = hash('sha256', $matches[1]);
        $statement = Database::connection()->prepare('SELECT id FROM users WHERE api_token_hash = ? LIMIT 1');
        $statement->execute([$hash]);
        $userId = $statement->fetchColumn();

        if (!$userId) {
            $this->json(['error' => 'Token API invalid sau revocat.'], 401);
        }

        return (int) $userId;
    }

    public function locations(): never
    {
        $this->authorize();
        $this->json(['data' => (new LocationRepository(Database::connection()))->all()]);
    }

    public function weather(): never
    {
        $this->authorize();
        $id = filter_input(INPUT_GET, 'location_id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            $this->json(['error' => 'Parametrul location_id este obligatoriu.'], 422);
        }
        $location = (new LocationRepository(Database::connection()))->find($id);
        if (!$location) {
            $this->json(['error' => 'Localitatea nu există.'], 404);
        }
        $this->json(['data' => (new WeatherRepository(Database::connection()))->latest($id)]);
    }

    public function archive(): never
    {
        $this->authorize();
        $id = filter_input(INPUT_GET, 'location_id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            $this->json(['error' => 'Parametrul location_id este obligatoriu.'], 422);
        }
        $this->json(['data' => (new WeatherRepository(Database::connection()))->archive($id)]);
    }

    public function alerts(): never
    {
        $userId = $this->authorize();
        $statement = Database::connection()->prepare(
            'SELECT a.*, l.name AS location
             FROM alerts a
             INNER JOIN locations l ON l.id = a.location_id
             WHERE a.user_id = ?
             ORDER BY a.created_at DESC'
        );
        $statement->execute([$userId]);
        $this->json(['data' => $statement->fetchAll()]);
    }

    public function createAlert(): never
    {
        $userId = $this->authorize();
        try {
            $data = json_decode((string) file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $this->json(['error' => 'Corpul solicitării nu conține JSON valid.'], 400);
        }

        if (!is_array($data)) {
            $this->json(['error' => 'Datele alertei sunt invalide.'], 400);
        }

        $metric = $data['metric'] ?? '';
        $operator = $data['operator'] ?? '';
        $threshold = filter_var($data['threshold'] ?? null, FILTER_VALIDATE_FLOAT);
        $locationId = filter_var($data['location_id'] ?? null, FILTER_VALIDATE_INT);

        if (!in_array($metric, ['temperature', 'humidity', 'wind_speed', 'precipitation'], true)
            || !in_array($operator, ['>', '>=', '<', '<=', '='], true)
            || $threshold === false || $locationId === false || $locationId < 1) {
            $this->json(['error' => 'Verifică localitatea, parametrul, operatorul și pragul alertei.'], 422);
        }

        $db = Database::connection();
        $location = (new LocationRepository($db))->find($locationId);
        if (!$location) {
            $this->json(['error' => 'Localitatea selectată nu există.'], 404);
        }

        $statement = $db->prepare(
            'INSERT INTO alerts(user_id, location_id, metric, operator, threshold)
             VALUES(?, ?, ?, ?, ?)'
        );
        $statement->execute([$userId, $locationId, $metric, $operator, $threshold]);
        $this->json(['message' => 'Alerta a fost creată.', 'id' => (int) $db->lastInsertId()], 201);
    }
}
