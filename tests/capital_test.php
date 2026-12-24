<?php
require __DIR__.'/../lib/capital.php';

$series = monthlyCapitalSeries([
    ['month'=>'2026-02','total'=>'100.125'],
    ['month'=>'2025-12','total'=>'-50'],
    ['month'=>'2026-04','total'=>'-200'],
    ['month'=>'2027-01','total'=>'999999']
], '2026-05-15');
if ($series['labels'] !== ['2025-12','2026-01','2026-02','2026-03','2026-04','2026-05']) throw new RuntimeException('Missing months or wrong year rollover');
if ($series['values'] !== [-50.0,-50.0,50.13,50.13,-149.88,-149.88]) throw new RuntimeException('Capital must carry deficits and earlier balances without rounding each monthly change');
if (monthlyCapitalSeries([], '2026-05-15') !== ['labels'=>['2026-05'],'values'=>[0.0]]) throw new RuntimeException('Empty capital history');
echo "PASS cumulative capital, deficits, empty months, future exclusion and monetary precision\n";
