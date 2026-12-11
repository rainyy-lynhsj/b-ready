

import Alpine from 'alpinejs';
import slideViewer from './slide-viewer';

window.Alpine = Alpine;
Alpine.data('slideViewer', slideViewer);

Alpine.start();
