import { Modal } from 'bootstrap';

/**
 * Modal de confirmação utilizando o estilo do Tabler.
 *
 * Retorna uma Promise que resolve para `true` quando o usuário
 * confirma e `false` quando cancela ou fecha o modal. Aceita um
 * callback `onConfirm` que recebe o próprio botão de confirmação
 * para que a chamada possa exibir loading e ser fechada apenas
 * após a resolução da requisição.
 *
 * @param {Object} options
 * @param {string} options.title
 * @param {string} options.message
 * @param {string} [options.confirmText]
 * @param {string} [options.cancelText]
 * @param {string} [options.confirmClass]
 * @param {string} [options.icon]
 * @param {(button: HTMLButtonElement) => Promise<void>|void} [options.onConfirm]
 */
export function confirmModal({
    title,
    message,
    confirmText = 'Confirmar',
    cancelText = 'Cancelar',
    confirmClass = 'btn-danger',
    icon = 'ti-alert-triangle',
    onConfirm = null,
} = {}) {
    return new Promise((resolve) => {
        const wrap = document.createElement('div');
        wrap.innerHTML = `
            <div class="modal modal-blur fade" tabindex="-1" role="dialog" aria-modal="true">
                <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        <div class="modal-status bg-danger"></div>
                        <div class="modal-body text-center py-4">
                            <i class="ti ${icon} icon mb-2 text-danger" style="font-size: 3rem; line-height: 1;"></i>
                            <h3>${title}</h3>
                            <div class="text-secondary">${message}</div>
                        </div>
                        <div class="modal-footer">
                            <div class="w-100">
                                <div class="row">
                                    <div class="col">
                                        <button type="button" class="btn w-100" data-bs-dismiss="modal">${cancelText}</button>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="btn ${confirmClass} w-100" data-action="confirm">${confirmText}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;

        const modalEl = wrap.firstElementChild;
        document.body.appendChild(modalEl);
        const modal = new Modal(modalEl);
        const confirmBtn = modalEl.querySelector('[data-action="confirm"]');
        let confirmed = false;

        confirmBtn.addEventListener('click', async () => {
            confirmed = true;
            if (onConfirm) {
                try {
                    await onConfirm(confirmBtn);
                } catch (err) {
                    console.error(err);
                }
            }
            modal.hide();
        });

        modalEl.addEventListener('hidden.bs.modal', () => {
            modalEl.remove();
            resolve(confirmed);
        });

        modal.show();
    });
}
