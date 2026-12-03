document.addEventListener('DOMContentLoaded', () => {
    // Menú móvil
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.toggle('hidden');
            mobileBtn.setAttribute('aria-expanded', String(isOpen));
            mobileBtn.querySelector('i')?.classList.toggle('fa-bars', !isOpen);
            mobileBtn.querySelector('i')?.classList.toggle('fa-xmark', isOpen);
        });
    }

    // Desplegables (menú de cuenta)
    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const panel = dropdown.querySelector('[data-dropdown-panel]');
        if (!trigger || !panel) return;

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            panel.classList.toggle('hidden');
        });
        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) panel.classList.add('hidden');
        });
    });

    // Botones +/- de cantidad
    document.querySelectorAll('[data-qty-step]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.qtyTarget);
            if (!input) return;
            const min = Number(input.min || 1);
            const max = Number(input.max || 99);
            const next = Math.min(max, Math.max(min, Number(input.value || 1) + Number(button.dataset.qtyStep)));
            input.value = next;
            if (button.dataset.qtyAutosubmit !== undefined) input.form?.requestSubmit();
        });
    });

    // Galería de la ficha de producto (vídeo / foto)
    const stage = document.querySelector('[data-media-stage]');
    document.querySelectorAll('[data-media-thumb]').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            if (!stage) return;
            stage.querySelectorAll('[data-media-item]').forEach((item) => {
                const isTarget = item.dataset.mediaItem === thumb.dataset.mediaThumb;
                item.classList.toggle('hidden', !isTarget);
                if (item.tagName === 'VIDEO') {
                    isTarget ? item.play() : item.pause();
                }
            });
            document.querySelectorAll('[data-media-thumb]').forEach((other) => {
                other.classList.toggle('border-tactical-accent', other === thumb);
                other.classList.toggle('border-zinc-800', other !== thumb);
            });
        });
    });

    // Confirmación antes de acciones destructivas
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    // Formato del número de tarjeta: grupos de 4
    const cardInput = document.querySelector('[data-card-number]');
    if (cardInput) {
        cardInput.addEventListener('input', () => {
            const digits = cardInput.value.replace(/\D/g, '').slice(0, 19);
            cardInput.value = digits.replace(/(.{4})/g, '$1 ').trim();
        });
    }
    const expiryInput = document.querySelector('[data-card-expiry]');
    if (expiryInput) {
        expiryInput.addEventListener('input', () => {
            const digits = expiryInput.value.replace(/\D/g, '').slice(0, 4);
            expiryInput.value = digits.length > 2 ? `${digits.slice(0, 2)}/${digits.slice(2)}` : digits;
        });
    }
});
