(() => {
    const form = document.getElementById('laptop-for-hire');
    const status = document.getElementById('rent-status');
    const button = form.querySelector('button[type="submit"]');
    const label = button.innerHTML;

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (button.disabled) return;
        button.disabled = true;
        button.textContent = 'Sending…';
        status.hidden = true;
        status.classList.remove('received');
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const result = await response.json();
            if (response.ok && result.success) {
                status.textContent = 'Request received. We’ll contact you about availability and pricing.';
                status.classList.add('received');
                form.reset();
            } else {
                status.textContent = response.status === 422 ? result.message :
                    'We couldn’t confirm your request. Please call 0724 404 935 for help.';
            }
        } catch {
            status.textContent = 'We couldn’t confirm your request. Check your connection or call 0724 404 935.';
        } finally {
            button.disabled = false;
            button.innerHTML = label;
            status.hidden = false;
            status.focus({preventScroll: true});
            status.scrollIntoView({block: 'center'});
        }
    });
})();
