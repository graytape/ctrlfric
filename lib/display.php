<?php
// Keep currency labels identical in server-rendered and dynamically loaded content.
function currencySymbols(): array {
    return ['EUR'=>'€','USD'=>'$','GBP'=>'£','ILS'=>'₪','CHF'=>'Fr.','CAD'=>'C$','AUD'=>'A$','JPY'=>'¥','CNY'=>'CN¥','HKD'=>'HK$','SGD'=>'S$','NZD'=>'NZ$','SEK'=>'kr','NOK'=>'kr','DKK'=>'kr','PLN'=>'zł','CZK'=>'Kč','HUF'=>'Ft','RON'=>'lei','INR'=>'₹','BRL'=>'R$','MXN'=>'MX$','ZAR'=>'R','KRW'=>'₩','TRY'=>'₺','AED'=>'د.إ','SAR'=>'ر.س','THB'=>'฿','PHP'=>'₱','IDR'=>'Rp','MYR'=>'RM','TWD'=>'NT$'];
}

function displayPreferences(array $settings): array {
    $saved = json_decode($settings['display_preferences'] ?? '', true);
    $saved = is_array($saved) ? $saved : [];
    $tension = $saved['chart_tension'] ?? 0.4;
    return [
        'currency_display' => ($saved['currency_display'] ?? '') === 'code' ? 'code' : 'symbol',
        'chart_tension' => is_numeric($tension) && is_finite((float)$tension) ? max(0, min(1, (float)$tension)) : 0.4
    ];
}

function currencyLabel(string $code, ?string $display = null): string {
    global $currency_display;
    return ($display ?? $currency_display ?? 'symbol') === 'code' ? $code : (currencySymbols()[$code] ?? $code);
}
