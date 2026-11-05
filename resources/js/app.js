import Alpine from 'alpinejs';
import { createSauranDashboard } from './sauran-dashboard';

window.Alpine = Alpine;
Alpine.data('sauranDashboard', () => createSauranDashboard(window.sauranDashboardConfig));
Alpine.start();
