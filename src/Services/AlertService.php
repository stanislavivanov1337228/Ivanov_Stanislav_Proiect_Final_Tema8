<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class AlertService
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function evaluate(int $locationId, array $reading): void
    {
        $fields = [
            'temperature' => 'temperature',
            'humidity' => 'humidity',
            'wind_speed' => 'wind_speed',
            'precipitation' => 'precipitation',
        ];

        $query = $this->db->prepare(
            'SELECT id, user_id, metric, operator, threshold, last_triggered_at
             FROM alerts
             WHERE location_id = ? AND is_active = 1'
        );
        $query->execute([$locationId]);

        $selectEvent = $this->db->prepare(
            'INSERT INTO alert_events(alert_id, actual_value, message, triggered_at)
             VALUES(?, ?, ?, NOW())'
        );
        $updateAlert = $this->db->prepare(
            'UPDATE alerts SET last_triggered_at = NOW() WHERE id = ?'
        );

        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $alert) {
            $metric = $alert['metric'];
            if (!isset($fields[$metric]) || !array_key_exists($fields[$metric], $reading)) {
                continue;
            }

            $actual = (float) $reading[$fields[$metric]];
            $threshold = (float) $alert['threshold'];
            $matched = match ($alert['operator']) {
                '>' => $actual > $threshold,
                '>=' => $actual >= $threshold,
                '<' => $actual < $threshold,
                '<=' => $actual <= $threshold,
                '=' => abs($actual - $threshold) < 0.00001,
                default => false,
            };

            if (!$matched) {
                continue;
            }

            $lastTriggered = $alert['last_triggered_at'];
            if ($lastTriggered && strtotime($lastTriggered) > time() - 21600) {
                continue;
            }

            $message = sprintf(
                'Pragul pentru %s a fost atins: valoare %.2f, condiție %s %.2f.',
                $metric,
                $actual,
                $alert['operator'],
                $threshold
            );
            $selectEvent->execute([(int) $alert['id'], $actual, $message]);
            $updateAlert->execute([(int) $alert['id']]);
        }
    }
}
