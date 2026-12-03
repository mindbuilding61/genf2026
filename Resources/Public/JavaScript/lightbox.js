(() => {
    'use strict';

    if (!window.HTMLDialogElement || document.querySelector('.genf-lightbox-dialog')) {
        return;
    }

    const english = document.documentElement.lang.toLowerCase().startsWith('en');
    const labels = english
        ? { title: 'Image preview', close: 'Close', previous: 'Previous image', next: 'Next image', loading: 'Loading image…', error: 'The image could not be loaded.', original: 'Open image', of: 'of' }
        : { title: 'Bildvergrößerung', close: 'Schließen', previous: 'Vorheriges Bild', next: 'Nächstes Bild', loading: 'Bild wird geladen …', error: 'Das Bild konnte nicht geladen werden.', original: 'Bild öffnen', of: 'von' };
    const dialog = document.createElement('dialog');
    dialog.className = 'genf-lightbox-dialog';
    dialog.setAttribute('aria-label', labels.title);
    const panel = document.createElement('div');
    panel.className = 'genf-lightbox-dialog__panel';
    const controls = document.createElement('div');
    controls.className = 'genf-lightbox-dialog__controls';
    const createButton = (label, text) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = text;
        button.setAttribute('aria-label', label);
        controls.append(button);
        return button;
    };
    const previous = createButton(labels.previous, '←');
    const counter = document.createElement('span');
    controls.append(counter);
    const next = createButton(labels.next, '→');
    const close = createButton(labels.close, '×');
    const media = document.createElement('div');
    const caption = document.createElement('p');
    caption.className = 'genf-lightbox-dialog__caption';
    const status = document.createElement('p');
    status.setAttribute('role', 'status');
    const original = document.createElement('a');
    original.className = 'genf-lightbox-dialog__original';
    original.textContent = labels.original;
    panel.append(controls, media, caption, status, original);
    dialog.append(panel);
    document.body.append(dialog);
    let links = [];
    let currentIndex = 0;
    let closing = false;
    let opener;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const show = (index) => {
        currentIndex = (index + links.length) % links.length;
        const link = links[currentIndex];
        const thumbnail = link.querySelector('img');
        const image = new Image();
        image.className = 'genf-lightbox-dialog__image';
        image.alt = thumbnail?.alt || '';
        const description = link.closest('figure')?.querySelector('figcaption')?.textContent.trim()
            || link.title || image.alt;
        caption.textContent = description;
        caption.hidden = !description;
        counter.textContent = (currentIndex + 1) + ' ' + labels.of + ' ' + links.length;
        previous.hidden = next.hidden = links.length < 2;
        status.textContent = labels.loading;
        original.href = link.href;
        original.hidden = true;
        image.onload = () => {
            if (media.firstChild !== image) return;
            status.textContent = '';
            if (!reducedMotion.matches) {
                image.animate([{ opacity: 0, transform: 'scale(.96)' }, { opacity: 1, transform: 'scale(1)' }], { duration: 220, easing: 'ease-out' });
            }
        };
        image.onerror = () => {
            if (media.firstChild !== image) return;
            status.textContent = labels.error;
            original.hidden = false;
        };
        media.replaceChildren(image);
        image.src = link.href;
    };

    const dismiss = async () => {
        if (closing || !dialog.open) return;
        closing = true;
        if (!reducedMotion.matches) {
            await panel.animate([{ opacity: 1, transform: 'scale(1)' }, { opacity: 0, transform: 'scale(.96)' }], { duration: 160, easing: 'ease-in', fill: 'forwards' }).finished.catch(() => {});
        }
        dialog.close();
        panel.getAnimations().forEach(animation => animation.cancel());
        closing = false;
    };

    previous.addEventListener('click', () => show(currentIndex - 1));
    next.addEventListener('click', () => show(currentIndex + 1));
    close.addEventListener('click', dismiss);
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dismiss();
    });
    dialog.addEventListener('cancel', event => {
        event.preventDefault();
        dismiss();
    });
    dialog.addEventListener('close', () => {
        document.documentElement.classList.remove('genf-lightbox-open');
        media.replaceChildren();
        opener?.focus();
    });
    dialog.addEventListener('keydown', event => {
        if (closing || event.altKey || event.ctrlKey || event.metaKey) return;
        if (event.key === 'Tab') {
            const focusable = Array.from(dialog.querySelectorAll('button, a[href]')).filter(element => element.getClientRects().length > 0);
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            show(currentIndex + (event.key === 'ArrowRight' ? 1 : -1));
        }
    });
    document.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest('a.genf-lightbox');
        if (!link || !link.querySelector('img') || !/^https?:$/.test(new URL(link.href).protocol)) return;
        event.preventDefault();
        if (closing || dialog.open) return;
        opener = link;
        const group = link.getAttribute('rel');
        links = group
            ? Array.from(document.querySelectorAll('a.genf-lightbox')).filter(candidate => candidate.getAttribute('rel') === group && candidate.querySelector('img') && /^https?:$/.test(new URL(candidate.href).protocol))
            : [link];
        show(links.indexOf(link));
        dialog.showModal();
        document.documentElement.classList.add('genf-lightbox-open');
        close.focus();
    });
})();
