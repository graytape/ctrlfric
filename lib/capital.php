<?php
// Monthly closing capital carries the full earlier balance, including deficits.
function monthlyCapitalSeries(array $months, string $asOf): array {
    $end = (new DateTimeImmutable($asOf))->modify('first day of this month')->setTime(0, 0);
    $changes = [];
    foreach ($months as $row) {
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $row['month']) && $row['month'] <= $end->format('Y-m')) {
            $changes[$row['month']] = (float)$row['total'];
        }
    }
    ksort($changes);
    $start = $changes ? new DateTimeImmutable(array_key_first($changes).'-01') : $end;
    $labels = []; $values = []; $balance = 0;
    for ($month = $start; $month <= $end; $month = $month->modify('+1 month')) {
        $key = $month->format('Y-m');
        $balance += $changes[$key] ?? 0;
        $labels[] = $key;
        $values[] = round($balance, 2);
    }
    return ['labels'=>$labels, 'values'=>$values];
}

function capitalHistory(mysqli $conn, int $uid, string $asOf): array {
    $value = generateCurrencyCases();
    $stmt = $conn->prepare("SELECT DATE_FORMAT(date, '%Y-%m') AS month,
        SUM(CASE WHEN type = 'Income' THEN $value ELSE -($value) END) AS total
        FROM cf_entries WHERE user_id = ? AND date <= ? GROUP BY month ORDER BY month");
    $stmt->bind_param('is', $uid, $asOf);
    $stmt->execute();
    return monthlyCapitalSeries($stmt->get_result()->fetch_all(MYSQLI_ASSOC), $asOf);
}
