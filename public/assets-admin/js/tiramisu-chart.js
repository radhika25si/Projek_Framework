/**
 * Berkah Kue v2 — Chart.js Override (Japanese Artisan Bakery Palette)
 * Curve 1: Toasted Kinako Gold (#D2852D)
 * Curve 2: Kyoto Matcha Green (#385B47)
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var COLOR_KINAKO = '#D2852D';
        var COLOR_MATCHA = '#385B47';
        var COLOR_TEXT   = '#482A1B';

        var attempts = 0;
        var maxAttempts = 40;

        var patchVisitorsChart = function () {
            var canvas = document.getElementById('myChart');
            if (!canvas) return;

            var chartInstance = Chart.getChart(canvas);
            if (!chartInstance) {
                if (attempts < maxAttempts) {
                    attempts++;
                    setTimeout(patchVisitorsChart, 50);
                }
                return;
            }
            if (chartInstance.data.datasets[0] && (chartInstance.data.datasets[0].borderColor === COLOR_KINAKO || chartInstance.data.datasets[0].borderColor?.[0] === COLOR_KINAKO)) {
                return;
            }

            if (chartInstance.data.datasets[0]) {
                chartInstance.data.datasets[0].label = 'Bulan Ini (Jt)';
                chartInstance.data.datasets[0].borderColor = COLOR_KINAKO;
                chartInstance.data.datasets[0].backgroundColor = COLOR_KINAKO;
                chartInstance.data.datasets[0].pointBackgroundColor = COLOR_KINAKO;
                chartInstance.data.datasets[0].pointBorderColor = '#FFFFFF';
                chartInstance.data.datasets[0].pointHoverBackgroundColor = COLOR_KINAKO;
            }

            if (chartInstance.data.datasets[1]) {
                chartInstance.data.datasets[1].label = 'Bulan Lalu (Jt)';
                chartInstance.data.datasets[1].borderColor = COLOR_MATCHA;
                chartInstance.data.datasets[1].backgroundColor = COLOR_MATCHA;
                chartInstance.data.datasets[1].pointBackgroundColor = COLOR_MATCHA;
                chartInstance.data.datasets[1].pointBorderColor = '#FFFFFF';
                chartInstance.data.datasets[1].pointHoverBackgroundColor = COLOR_MATCHA;
            }

            if (chartInstance.options.scales) {
                if (chartInstance.options.scales.x) {
                    chartInstance.options.scales.x.grid = chartInstance.options.scales.x.grid || {};
                    chartInstance.options.scales.x.ticks = chartInstance.options.scales.x.ticks || {};
                    chartInstance.options.scales.x.grid.color = 'rgba(72, 42, 27, 0.08)';
                    chartInstance.options.scales.x.ticks.color = COLOR_TEXT;
                }
                if (chartInstance.options.scales.y) {
                    chartInstance.options.scales.y.ticks = chartInstance.options.scales.y.ticks || {};
                    chartInstance.options.scales.y.ticks.color = COLOR_TEXT;
                    chartInstance.options.scales.y.grid = chartInstance.options.scales.y.grid || {};
                    chartInstance.options.scales.y.grid.color = 'rgba(72, 42, 27, 0.08)';
                }
            }

            if (chartInstance.options.plugins && chartInstance.options.plugins.title) {
                chartInstance.options.plugins.title.color = COLOR_TEXT;
                chartInstance.options.plugins.title.text = ['Grafik Tren Penjualan & Pendapatan', 'Periode 6 Bulan Terakhir'];
            }

            if (chartInstance.options.plugins && chartInstance.options.plugins.legend) {
                chartInstance.options.plugins.legend.labels = chartInstance.options.plugins.legend.labels || {};
                chartInstance.options.plugins.legend.labels.color = COLOR_TEXT;
            }

            chartInstance.update();
        };

        var patchCustomersChart = function () {
            var canvas = document.getElementById('customersChart');
            if (!canvas) return;

            var chartInstance = Chart.getChart(canvas);
            if (!chartInstance) return;

            if (chartInstance.options.plugins && chartInstance.options.plugins.title) {
                chartInstance.options.plugins.title.text = ['Tamu & Pelanggan Baru', 'Rata-rata 28 Tamu / Hari'];
                chartInstance.options.plugins.title.color = '#FFFFFF';
            }

            if (chartInstance.data.datasets[0]) {
                chartInstance.data.datasets[0].label = '+142 Pengunjung';
                chartInstance.data.datasets[0].borderColor = '#FFFFFF';
                chartInstance.data.datasets[0].backgroundColor = function (context) {
                    var chart = context.chart;
                    var ctx = chart.ctx;
                    var chartArea = chart.chartArea;
                    if (!chartArea) return null;

                    var gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                    gradient.addColorStop(0, 'rgba(255, 255, 255, 0.02)');
                    gradient.addColorStop(1, 'rgba(255, 255, 255, 0.35)');
                    return gradient;
                };
            }

            chartInstance.update();
        };

        setTimeout(function () {
            patchVisitorsChart();
            patchCustomersChart();
        }, 120);

        var themeSwitcher = document.querySelector('.theme-switcher');
        if (themeSwitcher) {
            themeSwitcher.addEventListener('click', function () {
                setTimeout(function () {
                    patchVisitorsChart();
                    patchCustomersChart();
                }, 60);
            });
        }
    });
})();
