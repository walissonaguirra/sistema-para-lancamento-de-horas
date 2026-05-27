/**
 * Toast simples para feedback de sucesso/erro.
 *
 * Cria um elemento posicionado no canto superior direito que
 * desaparece sozinho após alguns segundos.
 */

let container = null;

function ensureContainer() {
    if (container) return container;
    container = document.createElement('div');
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '2000';
    document.body.appendChild(container);
    return container;
}

/**
 * Exibe uma notificação curta na tela.
 */
export function notify(message, type = 'success') {
    const wrap = document.createElement('div');
    const colorClass = type === 'success' ? 'bg-success' : type === 'danger' ? 'bg-danger' : 'bg-primary';
    wrap.className = `toast show align-items-center text-white ${colorClass} border-0 mb-2`;
    wrap.role = 'alert';
    wrap.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Fechar"></button>
        </div>`;
    ensureContainer().appendChild(wrap);

    wrap.querySelector('.btn-close').addEventListener('click', () => wrap.remove());
    setTimeout(() => wrap.remove(), 4000);
}
