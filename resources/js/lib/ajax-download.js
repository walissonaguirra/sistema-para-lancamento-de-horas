import http from './http.js';
import { startLoading, stopLoading } from './loading.js';
import { notify } from './toast.js';

/**
 * Faz download de arquivo via AJAX exibindo loading no botão.
 *
 * Markup esperado:
 *
 *   <button type="button"
 *           class="btn"
 *           data-download="{{ route('reports.export.xlsx') }}"
 *           data-download-params="#filterForm"
 *           data-download-filename="relatorio.xlsx"
 *           data-loading-text="Gerando...">
 *       <i class="ti ti-file-spreadsheet text-success"></i> Exportar Excel
 *   </button>
 *
 * O atributo `data-download-params` pode apontar (via selector) para
 * um formulário cujos campos serão enviados como query string.
 */
function paramsFromSelector(selector) {
    if (!selector) return {};
    const form = document.querySelector(selector);
    if (!form) return {};
    const params = {};
    new FormData(form).forEach((value, key) => {
        if (value !== '') params[key] = value;
    });
    return params;
}

function filenameFromHeaders(headers, fallback) {
    const disposition = headers['content-disposition'] || headers['Content-Disposition'];
    if (disposition) {
        const match = /filename\*?=(?:UTF-8'')?["']?([^"';]+)/i.exec(disposition);
        if (match) return decodeURIComponent(match[1]);
    }
    return fallback;
}

function triggerBrowserDownload(blob, filename) {
    const url = URL.createObjectURL(blob);
    const anchor = document.createElement('a');
    anchor.href = url;
    anchor.download = filename;
    document.body.appendChild(anchor);
    anchor.click();
    document.body.removeChild(anchor);
    setTimeout(() => URL.revokeObjectURL(url), 500);
}

async function handleClick(button, event) {
    event.preventDefault();
    const url = button.dataset.download;
    if (!url) return;

    const params = paramsFromSelector(button.dataset.downloadParams);
    const fallbackName = button.dataset.downloadFilename || 'download';

    startLoading(button, button.dataset.loadingText || 'Gerando...');
    try {
        const res = await http.get(url, {
            params,
            responseType: 'blob',
            headers: { Accept: '*/*' },
        });
        const filename = filenameFromHeaders(res.headers, fallbackName);
        triggerBrowserDownload(res.data, filename);
    } catch (err) {
        console.error(err);
        notify('Erro ao gerar arquivo.', 'danger');
    } finally {
        stopLoading(button);
    }
}

export function initDownloadButtons(root = document) {
    root.querySelectorAll('[data-download]').forEach((button) => {
        if (button.dataset.downloadApplied) return;
        button.addEventListener('click', (e) => handleClick(button, e));
        button.dataset.downloadApplied = 'true';
    });
}
