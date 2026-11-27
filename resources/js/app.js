import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.querySelectorAll('[data-thousands-input]').forEach((input) => {
    const formatThousands = () => {
        const digits = input.value.replace(/\D/g, '');
        input.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };

    input.addEventListener('input', formatThousands);
    formatThousands();
});
