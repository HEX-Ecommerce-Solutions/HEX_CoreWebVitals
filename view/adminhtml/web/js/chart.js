// Inclusão do Chart.js via CDN já deve ser feita no layout ou aqui
// Por simplicidade, usaremos o requirejs para carregar
define([
    'jquery',
    'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js'
], function($, Chart) {
    // O código do gráfico será inserido inline no template, então não precisa de lógica aqui
    return Chart;
});