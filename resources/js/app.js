import 'bootstrap';
import '@tabler/core/dist/js/tabler.esm.min.js';

import { initDropdowns } from './lib/dropdown.js';
import { initMasks } from './lib/mask.js';
import { initDatepickers } from './lib/datepicker.js';
import { initSelects } from './lib/select.js';
import { initAjaxLists } from './lib/ajax-list.js';
import { initAjaxForms, flushPendingFlash } from './lib/ajax-form.js';
import { initDownloadButtons } from './lib/ajax-download.js';

/**
 * Inicializa todos os componentes da página no DOMContentLoaded.
 *
 * Os helpers em `lib/*.js` são idempotentes, então podem ser
 * chamados novamente após swaps de markup feitos por AJAX.
 */
function boot() {
    initDropdowns();
    initMasks();
    initDatepickers();
    initSelects();
    initAjaxLists();
    initAjaxForms();
    initDownloadButtons();
    flushPendingFlash();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
