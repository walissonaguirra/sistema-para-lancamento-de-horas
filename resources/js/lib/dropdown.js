import { Dropdown } from 'bootstrap';

/**
 * Garante que todos os triggers `[data-bs-toggle="dropdown"]`
 * tenham uma instância do Dropdown do Bootstrap inicializada.
 *
 * Apesar de o Bootstrap normalmente registrar isto via data-api,
 * a inicialização explícita evita problemas com tree-shaking de
 * bundlers (sideEffects) e com elementos inseridos via AJAX.
 *
 * Idempotente.
 */
export function initDropdowns(root = document) {
    root.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((el) => {
        if (!Dropdown.getInstance(el)) {
            new Dropdown(el);
        }
    });
}
