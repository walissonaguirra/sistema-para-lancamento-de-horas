import axios from 'axios';

/**
 * Instância pré-configurada do axios com headers compatíveis com
 * o sistema de validação AJAX do Laravel.
 *
 * Inclui automaticamente o token CSRF presente no <meta name="csrf-token">.
 */
const http = axios.create({
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        Accept: 'application/json',
    },
});

const tokenEl = document.querySelector('meta[name="csrf-token"]');
if (tokenEl) {
    http.defaults.headers.common['X-CSRF-TOKEN'] = tokenEl.getAttribute('content');
}

export default http;
