const EMOJI = ['🤯', '💥', '😭', '🗿', '🌈', '🤡', '✨', '💀', '🔥', '🐸', '😎', '🦆'];
const RESET_DELAY = 12000;

function createEmoji(index, count, originX, originY) {
    const piece = document.createElement('span');
    const angle = (index / count) * Math.PI * 2;
    const distance = 160 + Math.random() * Math.max(window.innerWidth, window.innerHeight) * 0.65;

    piece.className = 'chaos-emoji';
    piece.textContent = EMOJI[index % EMOJI.length];
    piece.style.left = `${originX}px`;
    piece.style.top = `${originY}px`;
    piece.style.setProperty('--burst-x', `${Math.cos(angle) * distance}px`);
    piece.style.setProperty('--burst-y', `${Math.sin(angle) * distance}px`);
    piece.style.setProperty('--emoji-size', `${24 + Math.random() * 32}px`);
    piece.style.setProperty('--emoji-turn', `${Math.random() * 720 - 360}deg`);
    piece.style.setProperty('--rest-x', `${Math.random() * 90 + 5}vw`);
    piece.style.setProperty('--rest-y', `${Math.random() * 70 + 15}vh`);
    piece.style.animationDelay = `${Math.random() * 0.25}s`;

    return piece;
}

function createOverlay(button, reducedMotion) {
    const overlay = document.createElement('div');
    overlay.className = 'chaos-overlay';
    overlay.setAttribute('aria-hidden', 'true');

    const banner = document.createElement('div');
    banner.className = 'chaos-banner';
    banner.textContent = 'CSS? APA ITU CSS??? 🌈';
    overlay.append(banner);

    const bounds = button.getBoundingClientRect();
    const originX = bounds.left + bounds.width / 2;
    const originY = bounds.top + bounds.height / 2;
    const count = reducedMotion ? 12 : 64;

    for (let index = 0; index < count; index++) {
        overlay.append(createEmoji(index, count, originX, originY));
    }

    if (!reducedMotion) {
        for (let index = 0; index < 16; index++) {
            const bouncer = document.createElement('span');
            const emoji = document.createElement('span');

            bouncer.className = 'chaos-bouncer';
            bouncer.style.setProperty('--rest-x', `${8 + (index % 4) * 24}vw`);
            bouncer.style.setProperty('--rest-y', `${15 + Math.floor(index / 4) * 19}vh`);
            bouncer.style.setProperty('--emoji-size', `${30 + Math.random() * 24}px`);
            bouncer.style.setProperty('--bounce-duration', `${1 + Math.random()}s`);
            bouncer.style.setProperty('--bounce-delay', `${-Math.random()}s`);
            emoji.textContent = EMOJI[index % EMOJI.length];
            bouncer.append(emoji);
            overlay.append(bouncer);
        }
    }

    return overlay;
}

export function initSurprise() {
    const button = document.querySelector('[data-surprise]');
    const message = document.querySelector('[data-surprise-message]');
    if (!button || !message) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const originalLabel = button.textContent;
    let active = false;
    let resetTimer;
    let overlay;

    function stop() {
        active = false;
        window.clearTimeout(resetTimer);
        document.body.classList.remove('surprise-chaos');
        overlay?.remove();
        overlay = null;
        button.textContent = originalLabel;
        button.setAttribute('aria-pressed', 'false');
        message.textContent = 'Oke, kembali profesional.';
    }

    button.setAttribute('aria-pressed', 'false');
    button.addEventListener('click', () => {
        if (active) {
            stop();
            return;
        }

        active = true;
        document.body.classList.add('surprise-chaos');
        button.textContent = 'CUKUP, BALIKIN 😭';
        button.setAttribute('aria-pressed', 'true');
        message.textContent = 'CSS-nya kabur. Tekan Escape atau klik lagi untuk menyelamatkan CV ini.';

        overlay = createOverlay(button, reducedMotion.matches);
        document.body.append(overlay);
        resetTimer = window.setTimeout(stop, RESET_DELAY);
    });

    const controller = new AbortController();

    document.addEventListener('page:before-replace', () => {
        stop();
        controller.abort();
    }, { once: true });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && active) {
            stop();
        }
    }, { signal: controller.signal });
}
