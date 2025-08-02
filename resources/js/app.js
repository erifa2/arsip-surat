import './bootstrap';
import 'bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

// Make Chart.js available globally
window.Chart = Chart;

// Start Alpine.js
window.Alpine = Alpine;
Alpine.start();

// Additional custom JavaScript
import './letters-form.js';