import Alpine from 'alpinejs';
import { createSauranDashboard } from './sauran-dashboard';
import { createSauranAdmin } from './sauran-admin';
import { createHorizontalTabSlider } from './tab-slider';

window.Alpine = Alpine;
Alpine.data('sauranDashboard', () => createSauranDashboard(window.sauranDashboardConfig));
Alpine.data('adminPortalApp', () => createSauranAdmin(window.adminPortalConfig));
Alpine.data('horizontalTabSlider', (options = {}) => createHorizontalTabSlider(options));
Alpine.start();
