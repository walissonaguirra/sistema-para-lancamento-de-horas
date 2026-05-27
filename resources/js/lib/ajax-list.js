import http from './http.js';
import { confirmModal } from './modal.js';
import { notify } from './toast.js';
import { startLoading, stopLoading } from './loading.js';
import { initMasks } from './mask.js';
import { initDatepickers } from './datepicker.js';
import { initSelects } from './select.js';

/**
 * Controla listagens com busca, filtro, paginação e remoção via AJAX.
 *
 * Estrutura esperada de markup:
 *
 *   <div data-ajax-list="{{ url da listagem }}">
 *       <form data-ajax-search>...</form>
 *       <div data-ajax-target>
 *           {{-- partial _table com tabela + .pagination --}}
 *       </div>
 *   </div>
 *
 * Comportamentos:
 *  - Inputs do form de busca disparam fetch (debounced) ou change
 *  - Cliques em `.pagination a` viram fetch AJAX
 *  - Cliques em `[data-delete]` abrem modal de confirmação e deletam via AJAX
 */
const DEBOUNCE_MS = 350;

function debounce(fn, wait) {
    let timer = null;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), wait);
    };
}

function buildUrl(base, params) {
    const url = new URL(base, window.location.origin);
    for (const [key, value] of Object.entries(params)) {
        if (value === null || value === undefined || value === '') {
            url.searchParams.delete(key);
        } else {
            url.searchParams.set(key, value);
        }
    }
    return url.toString();
}

function paramsFromForm(form) {
    if (!form) return {};
    const data = new FormData(form);
    const params = {};
    for (const [key, value] of data.entries()) {
        params[key] = value;
    }
    return params;
}

function setBusy(target, busy) {
    if (busy) {
        target.classList.add('opacity-50');
        target.style.pointerEvents = 'none';
    } else {
        target.classList.remove('opacity-50');
        target.style.pointerEvents = '';
    }
}

async function fetchInto(container, url, submitButton = null) {
    const target = container.querySelector('[data-ajax-target]');
    if (!target) return;
    setBusy(target, true);
    if (submitButton) startLoading(submitButton, submitButton.dataset.loadingText || 'Filtrando...');
    try {
        const res = await http.get(url, {
            headers: { Accept: 'text/html' },
            params: { partial: 1 },
        });
        target.innerHTML = res.data;
        initMasks(target);
        initDatepickers(target);
        initSelects(target);
        const cleanUrl = url.replace(/([?&])partial=1(&|$)/, (m, p1, p2) => (p2 === '&' ? p1 : ''));
        window.history.replaceState({}, '', cleanUrl);
    } catch (err) {
        console.error(err);
        notify('Erro ao carregar dados.', 'danger');
    } finally {
        setBusy(target, false);
        if (submitButton) stopLoading(submitButton);
    }
}

function initContainer(container) {
    const baseUrl = container.dataset.ajaxList;
    const form = container.querySelector('[data-ajax-search]');

    const refresh = (extra = {}, submitButton = null) => {
        const params = { ...paramsFromForm(form), ...extra };
        fetchInto(container, buildUrl(baseUrl, params), submitButton);
    };

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            refresh({}, form.querySelector('[type="submit"]'));
        });

        const debounced = debounce(refresh, DEBOUNCE_MS);

        form.querySelectorAll('input[type="text"], input[type="search"]').forEach((input) => {
            input.addEventListener('input', () => debounced());
        });

        form.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', () => refresh());
        });
    }

    container.addEventListener('click', async (e) => {
        const pageLink = e.target.closest('[data-ajax-target] .pagination a');
        if (pageLink) {
            e.preventDefault();
            fetchInto(container, pageLink.href);
            return;
        }

        const deleteBtn = e.target.closest('[data-delete]');
        if (deleteBtn) {
            e.preventDefault();
            const url = deleteBtn.dataset.delete;
            const ok = await confirmModal({
                title: 'Confirmar remoção',
                message: deleteBtn.dataset.deleteMessage || 'Esta ação não poderá ser desfeita.',
                confirmText: 'Remover',
                confirmClass: 'btn-danger',
                onConfirm: async (modalBtn) => {
                    startLoading(modalBtn, 'Removendo...');
                    try {
                        const res = await http.delete(url);
                        notify(res.data?.status || 'Registro removido.', 'success');
                        refresh();
                    } catch (err) {
                        console.error(err);
                        notify(err.response?.data?.message || 'Erro ao remover.', 'danger');
                    } finally {
                        stopLoading(modalBtn);
                    }
                },
            });
            if (!ok) return;
        }
    });
}

export function initAjaxLists(root = document) {
    root.querySelectorAll('[data-ajax-list]').forEach(initContainer);
}
