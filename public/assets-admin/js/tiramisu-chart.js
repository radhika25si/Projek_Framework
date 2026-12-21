/**
 * Berkah Kue v2: Chart.js Renderer (Data Nyata dari Database)
 * Warna 1: Toasted Kinako Gold (#D2852D)
 * Warna 2: Kyoto Matcha Green (#385B47)
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var canvas = document.getElementById('myChart');
        if (!canvas || typeof Chart === 'undefined') return;

        var labels = [];
        var stokData = [];
        var produkData = [];

        try {
            labels = JSON.parse(canvas.getAttribute('data-labels') || '[]');
            stokData = JSON.parse(canvas.getAttribute('data-stok') || '[]');
            produkData = JSON.parse(canvas.getAttribute('data-produk') || '[]');
        } catch (e) {
            return;
        }

        if (!labels.length) return;

        var getThemeColors = function () {
            var isDark = document.body.classList.contains('darkmode');
            return {
                text: isDark ? '#F1EDE8' : '#262320',
                muted: isDark ? '#A8A096' : '#6B655E',
                grid: isDark ? 'rgba(255, 250, 245, 0.08)' : 'rgba(38, 35, 32, 0.06)',
                kinako: isDark ? '#E5A963' : '#C27D38',
                matcha: isDark ? '#6AA889' : '#3E6B56'
            };
        };

        var palette = getThemeColors();
        var ctx = canvas.getContext('2d');

        var stockChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Stok (Unit)',
                        data: stokData,
                        backgroundColor: palette.matcha,
                        borderColor: palette.matcha,
                        borderRadius: 6,
                        maxBarThickness: 36
                    },
                    {
                        label: 'Jumlah Menu Produk',
                        data: produkData,
                        backgroundColor: palette.kinako,
                        borderColor: palette.kinako,
                        borderRadius: 6,
                        maxBarThickness: 36
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: palette.muted
                        },
                        grid: {
                            color: palette.grid
                        }
                    },
                    x: {
                        ticks: {
                            color: palette.muted
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            color: palette.text,
                            boxWidth: 10,
                            boxHeight: 10,
                            usePointStyle: true,
                            font: {
                                size: 12,
                                weight: '500'
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: ['Distribusi Stok dan Jumlah Produk per Kategori', 'Data langsung dari katalog Berkah Kue'],
                        align: 'start',
                        color: palette.text,
                        font: {
                            size: 16,
                            family: 'Plus Jakarta Sans',
                            weight: '700',
                            lineHeight: 1.4
                        },
                        padding: {
                            bottom: 14
                        }
                    }
                }
            }
        });

        var syncChartTheme = function () {
            var c = getThemeColors();
            stockChart.data.datasets[0].backgroundColor = c.matcha;
            stockChart.data.datasets[0].borderColor = c.matcha;
            stockChart.data.datasets[1].backgroundColor = c.kinako;
            stockChart.data.datasets[1].borderColor = c.kinako;
            stockChart.options.scales.y.ticks.color = c.muted;
            stockChart.options.scales.y.grid.color = c.grid;
            stockChart.options.scales.x.ticks.color = c.muted;
            stockChart.options.plugins.title.color = c.text;
            stockChart.options.plugins.legend.labels.color = c.text;
            stockChart.update();
        };

        var themeSwitcher = document.querySelector('.theme-switcher');
        if (themeSwitcher) {
            themeSwitcher.addEventListener('click', function () {
                setTimeout(syncChartTheme, 30);
            });
        }
    });
})();
