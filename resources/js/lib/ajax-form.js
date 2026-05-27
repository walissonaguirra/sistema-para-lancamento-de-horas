import http from './http.js';
import { startLoading, stopLoading } from './loading.js';
import { notify } from './toast.js';

/**
 * Faz submit de formulários via AJAX com tratamento de validação.
 *
 * Estrutura esperada:
 *
 *   <form method="POST" action="..." data-ajax-form data-success="{{ url }}">
 *       @csrf
 *       ...
 *       <button type="submit">Salvar</button>
 *   </form>
 *
 * Comportamentos:
 *  - Mostra spinner no botão submit
 *  - Limpa erros antigos antes de enviar
 *  - Erros 422 são exibidos em `.invalid-feedback` ao lado do input
 *  - Redireciona ao URL de `data-success` ou ao `redirect` da resposta
 */
function clearErrors(form) {
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('[data-error-for]').forEach((el) => {
        el.textContent = '';
        el.classList.remove('d-block');
    });
}

function showError(form, field, message) {
    const input = form.querySelector(`[name="${field}"]`);
    if (input) input.classList.add('is-invalid');

    const feedback = form.querySelector(`[data-error-for="${field}"]`);
    if (feedback) {
        feedback.textContent = message;
        feedback.classList.add('d-block');
    }
}

async function handleSubmit(form, event) {
    event.preventDefault();
    const submit = form.querySelector('[type="submit"]');
    clearErrors(form);
    startLoading(submit, submit.dataset.loadingText || 'Salvando...');

    try {
        const data = new FormData(form);
        const methodInput = form.querySelector('input[name="_method"]');
        const httpMethod = methodInput ? methodInput.value.toLowerCase() : (form.method || 'post').toLowerCase();

        const config = {
            method: httpMethod,
            url: form.action,
            data,
        };

        const res = await http.request(config);
        const redirect = res.data?.redirect || form.dataset.success;
        if (res.data?.status) {
            sessionStorage.setItem('flashStatus', res.data.status);
        }
        if (redirect) {
            window.location.href = redirect;
        } else {
            stopLoading(submit);
        }
    } catch (err) {
        stopLoading(submit);
        if (err.response?.status === 422 && err.response.data?.errors) {
            const errors = err.response.data.errors;
            for (const [field, messages] of Object.entries(errors)) {
                showError(form, field, messages[0]);
            }
            const first = form.querySelector('.is-invalid');
            if (first) first.focus();
        } else {
            console.error(err);
            notify(err.response?.data?.message || 'Erro ao salvar.', 'danger');
        }
    }
}

export function initAjaxForms(root = document) {
    root.querySelectorAll('form[data-ajax-form]').forEach((form) => {
        if (form.dataset.ajaxFormApplied) return;
        form.addEventListener('submit', (e) => handleSubmit(form, e));
        form.dataset.ajaxFormApplied = 'true';
    });
}

/**
 * Exibe uma mensagem persistida via sessionStorage após redirect.
 */
export function flushPendingFlash() {
    const status = sessionStorage.getItem('flashStatus');
    if (status) {
        sessionStorage.removeItem('flashStatus');
        notify(status, 'success');
    }
}
