import TomSelect from 'tom-select';
import 'tom-select/dist/css/tom-select.bootstrap5.css';

/**
 * Substitui `<select data-select>` pelo TomSelect.
 *
 * Usa `dropdownParent: 'body'` para evitar que o painel de opções
 * seja recortado por containers com overflow (ex.: o grid de filtros
 * do relatório, que ficava com a lista esticando o layout).
 *
 * Idempotente.
 */
const APPLIED_ATTR = 'data-select-applied';

export function initSelects(root = document) {
    root.querySelectorAll('select[data-select]').forEach((el) => {
        if (el.hasAttribute(APPLIED_ATTR)) return;
        new TomSelect(el, {
            allowEmptyOption: true,
            create: false,
            dropdownParent: 'body',
            placeholder: el.dataset.placeholder || el.querySelector('option[value=""]')?.textContent || 'Selecione...',
        });
        el.setAttribute(APPLIED_ATTR, 'true');
    });
}
