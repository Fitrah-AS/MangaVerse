import axios from 'axios';
import { initReader } from './reader';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

document.addEventListener('DOMContentLoaded', () => {
    const mobileSearchToggle = document.querySelector('[data-toggle-mobile-search]');
    const mobileSearchPanel = document.getElementById('mobile-search-panel');

    if (mobileSearchToggle && mobileSearchPanel) {
        mobileSearchToggle.addEventListener('click', () => {
            mobileSearchPanel.classList.toggle('hidden');
        });
    }

    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');

        if (!trigger || !menu) return;

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    });

    const navSearchInput = document.getElementById('navbar-search-input');
    if (navSearchInput) {
        document.addEventListener('keydown', (event) => {
            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                navSearchInput.focus();
                navSearchInput.select();
            }
        });
    }

    const catalogForm = document.querySelector('form[data-catalog-filter]');
    if (catalogForm) {
        catalogForm.addEventListener('submit', () => {
            const submitBtn = catalogForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memuat...';
            }
        });
    }

    initReader();
});
