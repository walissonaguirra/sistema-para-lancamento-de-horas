import flatpickr from 'flatpickr';
import { Portuguese } from 'flatpickr/dist/l10n/pt.js';
import 'flatpickr/dist/flatpickr.min.css';

/**
 * Substitui inputs com `data-datepicker` pelo flatpickr.
 *
 * Aceita os modos via data-attribute:
 *  - `data-datepicker="date"` → seletor de data (padrão)
 *  - `data-datepicker="time"` → seletor de hora
 *
 * Idempotente.
 */
const APPLIED_ATTR = 'data-datepicker-applied';

flatpickr.localize(Portuguese);

export function initDatepickers(root = document) {
    root.querySelectorAll('[data-datepicker]').forEach((el) => {
        if (el.hasAttribute(APPLIED_ATTR)) return;
        const mode = el.dataset.datepicker || 'date';

        if (mode === 'time') {
            flatpickr(el, {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'H:i',
                time_24hr: true,
                allowInput: true,
            });
        } else {
            flatpickr(el, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: true,
            });
        }

        el.setAttribute(APPLIED_ATTR, 'true');
    });
}
