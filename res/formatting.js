(() => {
    const config = window.displayConfig;
    window.currencyLabel = code => config.currencyDisplay === 'code' ? code : (config.symbols[code] || code);
    const numbers = new Intl.NumberFormat(config.language, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const axisNumbers = new Intl.NumberFormat(config.language, {maximumFractionDigits: 0});
    window.formatAxisMoney = (amount, code = config.currency) => `${axisNumbers.format(Number(amount))} ${currencyLabel(code)}`;
    window.formatMoney = (amount, code = config.currency) => `${numbers.format(Number(amount))} ${currencyLabel(code)}`;
})();
