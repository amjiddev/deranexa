/**
 * Chart.js Initialization Script
 * Loaded from CDN and initialized here
 */

(function () {
    'use strict';

    // Only initialize if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.warn('Chart.js not loaded. Skipping chart initialization.');
        return;
    }

    // ── Shared chart defaults (gold-on-dark) ─────────────────
    const gold     = '#C9A96E';
    const goldFade = 'rgba(201,169,110,0.12)';
    const blue     = '#60a5fa';
    const green    = '#34d399';
    const textMuted= 'rgba(232,220,200,0.45)';
    const gridLine = 'rgba(201,169,110,0.07)';

    Chart.defaults.color              = textMuted;
    Chart.defaults.borderColor        = gridLine;
    Chart.defaults.font.family        = "'Inter','Segoe UI',sans-serif";
    Chart.defaults.font.size          = 11;
    Chart.defaults.plugins.legend.display = false;

    const tooltipDefaults = {
        backgroundColor : '#1e1e1e',
        borderColor     : 'rgba(201,169,110,0.3)',
        borderWidth     : 1,
        titleColor      : gold,
        bodyColor       : 'rgba(232,220,200,0.8)',
        padding         : 10,
        cornerRadius    : 8,
    };

    // ── 1. Activity Trend (multi-line) ────────────────────────
    function initActivityChart() {
        const activityCtx = document.getElementById('activityChart');
        if (!activityCtx) return;

        const ctx = activityCtx.getContext('2d');
        const labels     = window.chartLabels || [];
        const inquiries  = window.chartInquiries || [];
        const projects   = window.chartProjects || [];
        const users      = window.chartUsers || [];

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Inquiries', data: inquiries,
                        borderColor: gold, backgroundColor: goldFade,
                        borderWidth: 2.5, fill: true, tension: 0.4,
                        pointBackgroundColor: gold, pointRadius: 4, pointHoverRadius: 6,
                    },
                    {
                        label: 'Projects', data: projects,
                        borderColor: blue, backgroundColor: 'rgba(96,165,250,0.08)',
                        borderWidth: 2, fill: true, tension: 0.4,
                        pointBackgroundColor: blue, pointRadius: 3, pointHoverRadius: 5,
                    },
                    {
                        label: 'Users', data: users,
                        borderColor: green, backgroundColor: 'rgba(52,211,153,0.08)',
                        borderWidth: 2, fill: true, tension: 0.4,
                        pointBackgroundColor: green, pointRadius: 3, pointHoverRadius: 5,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { ...tooltipDefaults, mode: 'index', intersect: false },
                },
                scales: {
                    x: { grid: { color: gridLine }, ticks: { color: textMuted } },
                    y: { grid: { color: gridLine }, ticks: { color: textMuted, stepSize: 1 }, beginAtZero: true },
                },
                interaction: { mode: 'nearest', axis: 'x', intersect: false },
            },
        });
    }

    // ── 2. Content Breakdown (doughnut) ───────────────────────
    function initContentChart() {
        const contentCtx = document.getElementById('contentChart');
        if (!contentCtx) return;

        const ctx = contentCtx.getContext('2d');
        const breakdown = window.contentBreakdown || {};
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(breakdown),
                datasets: [{
                    data: Object.values(breakdown),
                    backgroundColor: ['#C9A96E','#60a5fa','#34d399','#fbbf24','#a78bfa','#f472b6'],
                    borderColor: '#1a1a1a',
                    borderWidth: 3,
                    hoverOffset: 8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipDefaults,
                },
            },
        });
    }

    // ── 3. Inquiry Status (horizontal bar) ───────────────────
    function initInquiryStatusChart() {
        const statusCtx = document.getElementById('inquiryStatusChart');
        if (!statusCtx) return;

        const ctx = statusCtx.getContext('2d');
        const statuses = window.inquiryStatuses || {};
        const statusColors = { new:'#60a5fa', read: gold, replied:'#34d399', closed:'#9ca3af' };
        const labels = Object.keys(statuses).map(s => s.charAt(0).toUpperCase() + s.slice(1));
        const colors = Object.keys(statuses).map(s => statusColors[s] ?? gold);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Count',
                    data: Object.values(statuses),
                    backgroundColor: colors.map(c => c + '33'),
                    borderColor: colors,
                    borderWidth: 2,
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipDefaults,
                },
                scales: {
                    x: { grid: { color: gridLine }, ticks: { color: textMuted, stepSize: 1 }, beginAtZero: true },
                    y: { grid: { display: false }, ticks: { color: textMuted } },
                },
            },
        });
    }

    // ── 4. User Registrations (bar) ───────────────────────────
    function initUsersChart() {
        const usersCtx = document.getElementById('usersChart');
        if (!usersCtx) return;

        const ctx = usersCtx.getContext('2d');
        const labels = window.chartLabels || [];
        const users = window.chartUsers || [];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Registrations',
                    data: users,
                    backgroundColor: goldFade,
                    borderColor: gold,
                    borderWidth: 2,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(201,169,110,0.25)',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipDefaults,
                },
                scales: {
                    x: { grid: { color: gridLine }, ticks: { color: textMuted } },
                    y: { grid: { color: gridLine }, ticks: { color: textMuted, stepSize: 1 }, beginAtZero: true },
                },
            },
        });
    }

    // Initialize all charts when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initActivityChart();
            initContentChart();
            initInquiryStatusChart();
            initUsersChart();
        });
    } else {
        initActivityChart();
        initContentChart();
        initInquiryStatusChart();
        initUsersChart();
    }
})();
