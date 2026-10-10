/**
 * ====================================================
 *  tiramisu-chart.js
 *  Override warna Chart.js untuk tema "Modern Clean & Tiramisu"
 *  Berkah Kue Admin Dashboard
 * ====================================================
 *
 *  Pastikan file ini dimuat SETELAH script.js di bagian bawah <body>.
 *  File ini mengganti warna dataset grafik pengunjung menjadi:
 *    – Caramel Orange (#E8751A) untuk data utama
 *    – Mocha Brown   (#8C593B) untuk data pembanding
 *
 *  Juga menyesuaikan gridLine & titleColor agar tetap selaras
 *  saat dark-mode (jika masih digunakan) / light mode.
 * ====================================================
 */

(function () {
    'use strict';

    // Tunggu sampai DOM & Chart.js siap
    document.addEventListener('DOMContentLoaded', function () {

        /* --------------------------------------------------
           VARIABEL WARNA TEMA TIRAMISU
        -------------------------------------------------- */
        var COLOR_PRIMARY   = '#E8751A'; // Caramel Orange
        var COLOR_SECONDARY = '#8C593B'; // Mocha Brown
        var COLOR_BG_LIGHT  = '#F9F6F0'; // Oat Milk
        var COLOR_TEXT      = '#2E1A0F'; // Espresso Black

        /* --------------------------------------------------
           1. GRAFIK PENGUNJUNG (#myChart)
           Ganti warna setelah Chart dibuat oleh script.js
        -------------------------------------------------- */
        var attempts = 0;
        var maxAttempts = 40; // tunggu hingga 2 detik (40 × 50ms)

        var patchVisitorsChart = function () {
            var canvas = document.getElementById('myChart');
            if (!canvas) return;

            var chartInstance = Chart.getChart(canvas);
            if (!chartInstance) {
                // script.js belum membuat chart, coba lagi sebentar
                if (attempts < maxAttempts) {
                    attempts++;
                    setTimeout(patchVisitorsChart, 50);
                }
                return;
            }

            // Dataset 0 – data utama → Caramel Orange
            if (chartInstance.data.datasets[0]) {
                chartInstance.data.datasets[0].label              = 'Penjualan Bulan Ini (Juta Rp)';
                chartInstance.data.datasets[0].borderColor        = COLOR_PRIMARY;
                chartInstance.data.datasets[0].backgroundColor    = COLOR_PRIMARY;
                chartInstance.data.datasets[0].pointBackgroundColor = COLOR_PRIMARY;
                chartInstance.data.datasets[0].pointBorderColor   = '#FFFFFF';
                chartInstance.data.datasets[0].pointHoverBackgroundColor = COLOR_PRIMARY;
            }

            // Dataset 1 – data pembanding → Mocha Brown
            if (chartInstance.data.datasets[1]) {
                chartInstance.data.datasets[1].label              = 'Bulan Lalu (Juta Rp)';
                chartInstance.data.datasets[1].borderColor        = COLOR_SECONDARY;
                chartInstance.data.datasets[1].backgroundColor    = COLOR_SECONDARY;
                chartInstance.data.datasets[1].pointBackgroundColor = COLOR_SECONDARY;
                chartInstance.data.datasets[1].pointBorderColor   = '#FFFFFF';
                chartInstance.data.datasets[1].pointHoverBackgroundColor = COLOR_SECONDARY;
            }

            // Warna grid & label sumbu
            if (chartInstance.options.scales) {
                if (chartInstance.options.scales.x) {
                    chartInstance.options.scales.x.grid  = chartInstance.options.scales.x.grid  || {};
                    chartInstance.options.scales.x.ticks = chartInstance.options.scales.x.ticks || {};
                    chartInstance.options.scales.x.grid.color   = 'rgba(140, 89, 59, 0.12)';
                    chartInstance.options.scales.x.ticks.color  = COLOR_TEXT;
                }
                if (chartInstance.options.scales.y) {
                    chartInstance.options.scales.y.ticks = chartInstance.options.scales.y.ticks || {};
                    chartInstance.options.scales.y.ticks.color  = COLOR_TEXT;
                    chartInstance.options.scales.y.grid  = chartInstance.options.scales.y.grid  || {};
                    chartInstance.options.scales.y.grid.color   = 'rgba(140, 89, 59, 0.08)';
                }
            }

            // Judul & Teks Chart
            if (chartInstance.options.plugins && chartInstance.options.plugins.title) {
                chartInstance.options.plugins.title.color = COLOR_TEXT;
                chartInstance.options.plugins.title.text = ['Grafik Tren Penjualan & Pendapatan', 'Periode 6 Bulan Terakhir'];
            }

            // Legend
            if (chartInstance.options.plugins && chartInstance.options.plugins.legend) {
                chartInstance.options.plugins.legend.labels = chartInstance.options.plugins.legend.labels || {};
                chartInstance.options.plugins.legend.labels.color = COLOR_TEXT;
            }

            chartInstance.update();
            console.log('[tiramisu-chart] Sales chart patched ✓');
        };

        /* --------------------------------------------------
           2. GRAFIK PELANGGAN (#customersChart) – jika ada
        -------------------------------------------------- */
        var patchCustomersChart = function () {
            var canvas = document.getElementById('customersChart');
            if (!canvas) return;

            var chartInstance = Chart.getChart(canvas);
            if (!chartInstance) return;

            if (chartInstance.options.plugins && chartInstance.options.plugins.title) {
                chartInstance.options.plugins.title.text = ['Tamu & Pelanggan Baru', 'Rata-rata 28 Tamu / Hari'];
            }

            if (chartInstance.data.datasets[0]) {
                chartInstance.data.datasets[0].label           = '+142 Pengunjung';
                chartInstance.data.datasets[0].borderColor     = COLOR_PRIMARY;
                chartInstance.data.datasets[0].backgroundColor = function (context) {
                    var chart = context.chart;
                    var ctx   = chart.ctx;
                    var chartArea = chart.chartArea;
                    if (!chartArea) return null; // HARUS null, jika string/array akan error saat inisiasi

                    var gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                    gradient.addColorStop(0, 'rgba(232, 117, 26, 0.0)');
                    gradient.addColorStop(1, 'rgba(232, 117, 26, 0.55)');
                    return gradient;
                };
            }

            chartInstance.update();
            console.log('[tiramisu-chart] Customers chart patched ✓');
        };

        /* --------------------------------------------------
           3. Jalankan patch setelah script.js selesai
        -------------------------------------------------- */
        // Mulai polling segera setelah DOM siap
        setTimeout(function () {
            patchVisitorsChart();
            patchCustomersChart();
        }, 100);

        /* --------------------------------------------------
           4. Patch ulang saat dark-mode toggle diklik
           (karena script.js memanggil addData() yang
            me-reset warna gridLine & titleColor)
        -------------------------------------------------- */
        var themeSwitcher = document.querySelector('.theme-switcher');
        if (themeSwitcher) {
            themeSwitcher.addEventListener('click', function () {
                // Tunggu script.js selesai update chart-nya dulu
                setTimeout(function () {
                    patchVisitorsChart();
                    patchCustomersChart();
                }, 50);
            });
        }

        console.log('[tiramisu-chart] Tiramisu chart theme loaded ✓');
    });

})();
