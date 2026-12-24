<?php
require __DIR__.'/../lib/finance.php';
require __DIR__.'/../lib/currencies.php';
function check($condition,$label) {if (!$condition) throw new RuntimeException($label);}
$legacy=['EUR'=>['EUR'=>1,'USD'=>.96,'GBP'=>1.21,'ILS'=>.26]];
$preferences=currencyPreferences([], 'EUR',$legacy);
check(newEntryRate('USD',$preferences)[0]===.96,'initial default');
$preferences['rates']['USD']=.8;
$first=newEntryRate('USD',$preferences);
$preferences['rates']['USD']=.7;
check($first[0]===.8 && newEntryRate('USD',$preferences)[0]===.7,'snapshot independent from later defaults');
$preferences['auto']=true;
$calls=0;
$api=static function($path) use (&$calls) {
    $calls++; parse_str(parse_url($path,PHP_URL_QUERY),$query);
    check($query['base']==='EUR' && $query['quotes']==='USD','account and entry currency in API parameters');
    return [['base'=>'EUR','quote'=>'USD','rate'=>2,'date'=>'2026-11-06']];
};
check(newEntryRate('USD',$preferences,'99',$api)===[99.0,'EUR',null] && $calls===0,'manual override skips automatic lookup');
check(newEntryRate('USD',$preferences,'',$api)===[.5,'EUR','2026-11-06'],'automatic direction');
check(roundCurrencyRate(1.23456)===1.235 && roundCurrencyRate(.00001)>0,'three decimals without zeroing tiny rates');
newEntryRate('USD',$preferences,'',$api);check($calls===2,'fresh lookup per added entry');
check(newEntryRate('EUR',$preferences,'',$api)===[1.0,'EUR',null] && $calls===2,'same-currency does not call network');
try {newEntryRate('CAD',$preferences,'1',$api);throw new LogicException('disabled currency accepted');}catch(RuntimeException $e) {}
try {frankfurterRates('EUR',['USD','CHF'],static fn($path)=>[['base'=>'EUR','quote'=>'USD','rate'=>2,'date'=>'2026-11-06']]);throw new LogicException('partial response accepted');}catch(RuntimeException $e) {}
$rebased=currencyPreferences(['currency_preferences'=>json_encode(['base'=>'EUR','enabled'=>['EUR','USD'],'rates'=>['EUR'=>1,'USD'=>.8]])], 'USD',$legacy);
check($rebased['rates']['EUR']===1.25,'changing reference currency preserves default direction');
echo "PASS default snapshots, API direction, automatic calls, disabled currencies, partial responses and rebasing\n";
