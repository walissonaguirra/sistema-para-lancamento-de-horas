/**
 * Helpers para feedback de loading em botões.
 *
 * Salva o HTML original do botão em um atributo temporário e o
 * substitui por um spinner enquanto a ação está em andamento.
 */

const ORIGINAL_HTML_ATTR = 'data-original-html';

/**
 * Ativa o estado de loading em um botão.
 */
export function startLoading(button, text = 'Carregando...') {
    if (!button || button.disabled) return;
    button.setAttribute(ORIGINAL_HTML_ATTR, button.innerHTML);
    button.disabled = true;
    button.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> ${text}`;
}

/**
 * Restaura o botão para o estado original.
 */
export function stopLoading(button) {
    if (!button) return;
    const original = button.getAttribute(ORIGINAL_HTML_ATTR);
    if (original !== null) {
        button.innerHTML = original;
        button.removeAttribute(ORIGINAL_HTML_ATTR);
    }
    button.disabled = false;
}

/**
 * Executa uma promise envolvida em estado de loading do botão.
 */
export async function withLoading(button, fn, text) {
    startLoading(button, text);
    try {
        return await fn();
    } finally {
        stopLoading(button);
    }
}
