(() => {
    const config = window.displayConfig;
    window.currencyLabel = code => config.currencyDisplay === 'code' ? code : (config.symbols[code] || code);
    const numbers = new Intl.NumberFormat(config.language, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    window.formatMoney = (amount, code = config.currency) => `${numbers.format(Number(amount))} ${currencyLabel(code)}`;
})();
