import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { installCsrfFetch, statusBadge, fmtDate, fmtDateTime } from './helpers';
import { initMotion } from './motion';
import registerPublic from './public';
import registerAdmin from './admin';

installCsrfFetch();

// Helpers available inside Alpine expressions in the Blade templates.
window.statusBadge = statusBadge;
window.fmtDate = fmtDate;
window.fmtDateTime = fmtDateTime;

Alpine.plugin(collapse);
registerPublic(Alpine);
registerAdmin(Alpine);

window.Alpine = Alpine;
Alpine.start();

initMotion();
