<?php
require __DIR__ . '/../lib/finance.php';
$checks = [
 ['2026-10-02',1,['2026-10-01','2026-10-31']],
 ['2026-10-02',15,['2026-09-15','2026-10-14']],
 ['2026-10-15',15,['2026-10-15','2026-11-14']],
 ['2026-02-28',31,['2026-02-28','2026-03-30']],
 ['2024-02-29',31,['2024-02-29','2024-03-30']],
 ['2026-01-01',31,['2025-12-31','2026-01-30']],
 ['2026-03-01',31,['2026-02-28','2026-03-30']],
];
foreach($checks as [$date,$day,$expected]) {
 if(budgetPeriod($date,$day)!==$expected) throw new Exception('Period mismatch');
}
echo 'PASS seven period boundaries including leap February and year rollover', PHP_EOL;
