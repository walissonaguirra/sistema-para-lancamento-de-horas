import IMask from 'imask';

/**
 * Aplica máscaras de input baseadas em data-attributes.
 *
 * Suportado:
 *  - `data-mask="cpf"`    → 000.000.000-00
 *
 * Idempotente: ignora elementos que já tenham máscara aplicada.
 */
const MASKS = {
    cpf: { mask: '000.000.000-00' },
};

const APPLIED_ATTR = 'data-mask-applied';

export function initMasks(root = document) {
    root.querySelectorAll('[data-mask]').forEach((el) => {
        if (el.hasAttribute(APPLIED_ATTR)) return;
        const config = MASKS[el.dataset.mask];
        if (!config) return;
        IMask(el, config);
        el.setAttribute(APPLIED_ATTR, 'true');
    });
}
