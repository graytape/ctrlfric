<?php
require __DIR__.'/../lib/finance.php';
require __DIR__.'/../lib/i18n.php';
require __DIR__.'/../lib/entry-filters.php';
function generateCurrencyCases() {return '(amount * 2)';}
$filters=entryFilters(['query'=>"x%' OR 1=1",'category'=>'food','amount_min'=>'10','amount_max'=>'20'],'2026-11-01','2026-11-30');
[$where,$types,$values]=entryWhere($filters,9);
if (str_contains($where,"OR 1=1") || $values[0]!==9 || !str_contains($where,'(amount * 2) > ?')) throw new RuntimeException('Unsafe or incorrect account-currency filtering');
$filters['amount_mode']='original';[$where]=entryWhere($filters,9);
if(!str_contains($where,'amount > ?') || str_contains($where,'amount * 2')) throw new RuntimeException('Wrong original-amount filtering');
try{entryFilters(['amount_min'=>'20','amount_max'=>'10'],'2026-11-01','2026-11-30');throw new LogicException('Invalid range accepted');}catch(InvalidArgumentException $e){}
$filters['sort']='SQL injection';if(entryOrder($filters)!=='date DESC,id DESC')throw new RuntimeException('Unsafe sorting');
echo "PASS parameterized filters, converted/raw amount boundaries and sorting whitelist\n";
