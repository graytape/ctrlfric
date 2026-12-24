<?php
require __DIR__.'/../lib/finance.php';
require __DIR__.'/../lib/currencies.php';

foreach (['en-US','it-IT','fr-FR','es-ES','de-DE'] as $language) {
    foreach (currencyCatalog() as $code=>$meta) {
        foreach (['symbol','code'] as $display) {
            $formatter = new BasicCurrencyFormatter($language, $display);
            $label = $display === 'code' ? $code : currencySymbols()[$code];
            if ($formatter->formatCurrency(1234.56,$code) !== $formatter->format(1234.56).' '.$label) throw new RuntimeException('Inconsistent currency label: '.$language.' '.$code);
        }
    }
}
if (displayPreferences([]) !== ['currency_display'=>'symbol','chart_tension'=>0.4]) throw new RuntimeException('Invalid defaults');
foreach (['broken','null','[]'] as $json) {
    if (displayPreferences(['display_preferences'=>$json]) !== displayPreferences([])) throw new RuntimeException('Invalid JSON fallback');
}
foreach ([-1=>0,2=>1] as $input=>$expected) {
    $prefs = displayPreferences(['display_preferences'=>json_encode(['chart_tension'=>$input,'currency_display'=>'code'])]);
    if ($prefs['chart_tension'] != $expected || $prefs['currency_display'] !== 'code') throw new RuntimeException('Invalid preference bounds');
}
echo "PASS currency notation in all five languages and safe display preference defaults\n";
