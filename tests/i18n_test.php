<?php
require __DIR__.'/../lib/finance.php';
require __DIR__.'/../lib/i18n.php';
set_error_handler(static function($severity,$message,$file,$line) {throw new ErrorException($message,0,$severity,$file,$line);});
$english=loadTranslations('en-US');
foreach(supportedLanguages() as $locale=>$name) {
    ob_start();$translations=loadTranslations($locale);$output=ob_get_clean();
    if ($output!=='') throw new RuntimeException('Language file emitted output: '.$locale);
    if (array_diff(array_keys($english),array_keys($translations))) throw new RuntimeException('Missing dictionary keys: '.$locale);
    foreach(['Load More','Loading...','Preferences','Invalid action'] as $key) if (!is_string($translations[$key]) || $translations[$key]==='') throw new RuntimeException('Missing UI translation: '.$key);
    $preset=defaultCategoryConfig($locale);
    if(count($preset['categories'])!==25 || count(array_unique($preset['categories']))!==25 || count($preset['macrocategories'])!==7) throw new RuntimeException('Incomplete category preset: '.$locale);
}
if (normalizeLanguage(['not a locale'])!=='en-US' || requestString(['id'=>['1']],'id')!=='') throw new RuntimeException('Unsafe request fallback');
if ((new BasicCurrencyFormatter('de-DE'))->format(1234.56)!=='1.234,56') throw new RuntimeException('Localized number fallback');
echo "PASS five complete language dictionaries, clean JSON/header includes, category presets and safe request defaults\n";
