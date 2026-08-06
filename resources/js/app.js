import './bootstrap';
import Chart from 'chart.js/auto';

// Expose Chart globally so every Blade view (delta analysis, analytics,
// dashboards, report charts) can use `new Chart(...)` without loading the
// library from a CDN — no more "reload the page for graphs to appear".
window.Chart = Chart;
