/**
 * ============================================================
 *  Dashboard charts (Chart.js)
 *  Reads window.DASH_DATA injected by dashboard.php / reports.php
 * ============================================================
 */
(function () {
    'use strict';

    const data = window.DASH_DATA || null;
    if (!data) return;

    const TEAL   = '#0F766E';
    const TEAL_2 = '#2DD4BF';
    const AMBER  = '#F59E0B';
    const BLUE   = '#3B82F6';
    const VIOLET = '#8B5CF6';
    const GRID   = 'rgba(148, 163, 184, 0.18)';

    const font = { family: "'Plus Jakarta Sans', sans-serif", weight: 600 };
    Chart.defaults.font.family = font.family;

    /* ============ 1. Monthly chart (dashboard + reports) ============ */
    const monthlyEl = document.getElementById('monthlyChart');
    if (monthlyEl && data.monthly) {
        const isReport = !!data.report;

        const labels = data.monthly.labels;
        const total  = data.monthly.data;

        const ctx = monthlyEl.getContext('2d');
        let chart;

        function buildChart(type) {
            const stacked = type === 'bar';
            const datasets = isReport
                ? [
                    { label: 'Taxi', data: data.monthly.taxi, backgroundColor: BLUE, borderRadius: 5, maxBarThickness: 22 },
                    { label: 'Catering', data: data.monthly.catering, backgroundColor: AMBER, borderRadius: 5, maxBarThickness: 22 }
                ]
                : [{ label: 'Bookings', data: total, backgroundColor: TEAL, borderRadius: 7, maxBarThickness: 26 }];

            return new Chart(ctx, {
                type: type,
                data: { labels: labels, datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            display: isReport,
                            position: 'top',
                            labels: { color: '#64748B', usePointStyle: true, pointStyle: 'circle', padding: 16, font: font }
                        },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleFont: { family: font.family, weight: 700 },
                            bodyFont: { family: font.family },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: true,
                            boxPadding: 4
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94A3B8', font: font },
                            stacked: stacked
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: GRID },
                            border: { display: false },
                            ticks: { color: '#94A3B8', stepSize: Math.max(1, Math.ceil(Math.max.apply(null, total) / 4)), precision: 0 }
                        }
                    }
                }
            });
        }

        window.__monthlyChart = buildChart('bar');

        window.toggleMonthlyType = function () {
            const next = window.__monthlyChart.config.type === 'bar' ? 'line' : 'bar';
            window.__monthlyChart.destroy();
            window.__monthlyChart = buildChart(next);
        };
    }

    /* ============ 2. Service-wise doughnut ============ */
    const serviceEl = document.getElementById('serviceChart');
    if (serviceEl && data.service) {
        const items = data.service;
        const ctx = serviceEl.getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: items.map(function (i) { return i.label; }),
                datasets: [{
                    data: items.map(function (i) { return i.value; }),
                    backgroundColor: items.map(function (i) { return i.color; }),
                    borderWidth: 4,
                    borderColor: '#FFFFFF',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        bodyFont: { family: font.family },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function (c) {
                                const total = c.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                const pct = total ? Math.round(c.parsed / total * 100) : 0;
                                return ' ' + c.label + ': ' + c.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    /* ============ 3. Report service chart ============ */
    const repEl = document.getElementById('reportServiceChart');
    if (repEl && data.service) {
        const items = data.service;
        new Chart(repEl.getContext('2d'), {
            type: 'pie',
            data: {
                labels: items.map(function (i) { return i.label; }),
                datasets: [{
                    data: items.map(function (i) { return i.value; }),
                    backgroundColor: items.map(function (i) { return i.color; }),
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        bodyFont: { family: font.family },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function (c) {
                                const total = c.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                const pct = total ? Math.round(c.parsed / total * 100) : 0;
                                return ' ' + c.label + ': ' + c.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    /* ============ 4. Trend chart (reports) ============ */
    const trendEl = document.getElementById('trendChart');
    if (trendEl && data.monthly && data.report) {
        new Chart(trendEl.getContext('2d'), {
            type: 'line',
            data: {
                labels: data.monthly.labels,
                datasets: [
                    {
                        label: 'Total',
                        data: data.monthly.data,
                        borderColor: TEAL,
                        backgroundColor: 'rgba(15, 118, 110, 0.10)',
                        fill: true,
                        tension: 0.42,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: TEAL,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    },
                    {
                        label: 'Taxi',
                        data: data.monthly.taxi,
                        borderColor: BLUE,
                        backgroundColor: 'transparent',
                        tension: 0.42,
                        borderWidth: 2,
                        borderDash: [5, 4],
                        pointRadius: 3
                    },
                    {
                        label: 'Catering',
                        data: data.monthly.catering,
                        borderColor: AMBER,
                        backgroundColor: 'transparent',
                        tension: 0.42,
                        borderWidth: 2,
                        borderDash: [5, 4],
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { color: '#64748B', usePointStyle: true, pointStyle: 'circle', padding: 16, font: font } },
                    tooltip: { backgroundColor: '#0F172A', bodyFont: { family: font.family }, padding: 12, cornerRadius: 10 }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94A3B8', font: font } },
                    y: { beginAtZero: true, grid: { color: GRID }, border: { display: false }, ticks: { color: '#94A3B8', precision: 0 } }
                }
            }
        });
    }
})();
