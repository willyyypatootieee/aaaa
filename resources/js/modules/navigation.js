function pageAssets(page) {
    return [...page.querySelectorAll('link[rel="stylesheet"], script[src]')]
        .map((element) => element.href || element.src)
        .join('\n');
}

function focusContent(url) {
    let target;

    try {
        target = url.hash ? document.getElementById(decodeURIComponent(url.hash.slice(1))) : null;
    } catch {
        target = null;
    }

    target ||= document.querySelector('[role="alert"], [role="status"], main');
    target?.setAttribute('tabindex', '-1');
    target?.focus({ preventScroll: true });

    if (url.hash && target) {
        target.scrollIntoView();
    } else {
        window.scrollTo({ top: 0, behavior: 'instant' });
    }
}

export function initNavigation(onPageChange) {
    let busy = false;

    async function visit(url, options = {}, historyMode = 'push') {
        if (busy) {
            return;
        }

        busy = true;
        document.documentElement.classList.add('is-navigating');
        document.querySelector('main')?.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                ...options,
                credentials: 'same-origin',
                headers: { Accept: 'text/html' },
            });
            const destination = new URL(response.url);
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');

            if (destination.origin !== location.origin || !response.headers.get('content-type')?.includes('text/html')
                || !page.querySelector('.page-shell') || pageAssets(page) !== pageAssets(document)) {
                location.assign(destination.href);
                return;
            }

            if (!response.redirected) {
                destination.hash = url.hash;
            }

            document.dispatchEvent(new Event('page:before-replace'));
            document.title = page.title;
            document.documentElement.lang = page.documentElement.lang;
            document.body.replaceWith(page.body);

            if (historyMode === 'push') {
                history.pushState({}, '', destination);
            } else {
                history.replaceState({}, '', destination);
            }

            onPageChange();
            focusContent(destination);
        } catch {
            if (!options.method || options.method === 'GET') {
                location.assign(url.href);
            } else {
                const notice = document.createElement('div');
                notice.className = 'notice notice-error';
                notice.setAttribute('role', 'alert');
                notice.textContent = 'Koneksi terputus. Periksa apakah perubahan tersimpan sebelum mencoba lagi.';
                document.querySelector('main')?.prepend(notice);
                notice.setAttribute('tabindex', '-1');
                notice.focus();
            }
        } finally {
            busy = false;
            document.documentElement.classList.remove('is-navigating');
            document.querySelector('main')?.removeAttribute('aria-busy');
        }
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');

        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey
            || event.shiftKey || event.altKey || link.hasAttribute('download')
            || (link.target && link.target !== '_self') || link.hasAttribute('data-no-navigation')) {
            return;
        }

        const url = new URL(link.href);

        if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)
            || (url.pathname === location.pathname && url.search === location.search && url.hash)) {
            return;
        }

        event.preventDefault();
        visit(url);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        const url = new URL(event.submitter?.hasAttribute('formaction') ? event.submitter.formAction : form.action);

        if (event.defaultPrevented || url.origin !== location.origin || form.target
            || form.hasAttribute('data-no-navigation')) {
            return;
        }

        const method = (event.submitter?.hasAttribute('formmethod') ? event.submitter.formMethod : form.method).toUpperCase();
        if (!['GET', 'POST'].includes(method)) {
            return;
        }

        event.preventDefault();
        const data = new FormData(form, event.submitter);

        if (method === 'GET') {
            url.search = new URLSearchParams(data).toString();
            visit(url);
        } else {
            visit(url, { method, body: data });
        }
    });

    window.addEventListener('popstate', () => {
        if (busy) {
            location.reload();
            return;
        }

        visit(new URL(location.href), {}, 'replace');
    });
}
