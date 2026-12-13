<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class AlertService
{
    public function __construct(
        private PDO $db
    ) {
    }

    public function evaluate(int $locationId, array $reading): void
    {
        $temperature = (float) ($reading['temperature'] ?? 0);
        $humidity = (float) ($reading['humidity'] ?? 0);
        $windSpeed = (float) ($reading['wind_speed'] ?? 0);

        $alerts = [];

        if ($temperature >= 35) {
            $alerts[] = [
                'Temperatură ridicată',
                'Temperatura a depășit 35°C.'
            ];
        }

        if ($temperature <= -10) {
            $alerts[] = [
                'Temperatură scăzută',
                'Temperatura a coborât sub -10°C.'
            ];
        }

        if ($humidity >= 85) {
            $alerts[] = [
                'Umiditate ridicată',
                'Umiditatea relativă a depășit 85%.'
            ];
        }

        if ($windSpeed >= 50) {
            $alerts[] = [
                'Vânt puternic',
                'Viteza vântului a depășit 50 km/h.'
            ];
        }

        if (!$alerts) {
            return;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO alerts (location_id, title, message, created_at)
             VALUES (:location_id, :title, :message, NOW())'
        );

        foreach ($alerts as [$title, $message]) {
            $stmt->execute([
                'location_id' => $locationId,
                'title' => $title,
                'message' => $message
            ]);
        }
    }
}
