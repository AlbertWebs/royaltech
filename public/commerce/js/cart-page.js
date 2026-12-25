(() => {
    const cart = document.querySelector('.basket');
    const dialog = cart.querySelector('dialog');
    if (!dialog) return;

    const status = cart.querySelector('.basket-message');
    const currency = new Intl.NumberFormat('en-KE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const money = amount => 'KES ' + currency.format(amount);
    const checkout = document.querySelectorAll('.basket-primary, .checkout-nav');
    let pending = false;
    let nextPage;

    function busy(value) {
        pending = value;
        cart.setAttribute('aria-busy', String(value));
        checkout.forEach(link => link.setAttribute('aria-disabled', String(value)));
        cart.querySelectorAll('.basket-quantity input').forEach(input => input.readOnly = value);
    }

    checkout.forEach(link => link.addEventListener('click', event => {
        if (pending) {
            event.preventDefault();
            nextPage = link.href;
        }
    }));

    cart.querySelectorAll('.basket-quantity').forEach(form => {
        const input = form.elements.quantity;
        const row = form.closest('article');
        const [minus, plus] = form.querySelectorAll('button');
        let saved = input.value;

        input.addEventListener('change', () => {
            if (!input.checkValidity()) {
                input.value = saved;
                status.textContent = 'Enter a whole quantity between 1 and 1,000.';
            } else if (input.value !== saved) {
                form.requestSubmit();
            }
        });
        input.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                form.requestSubmit();
            }
        });

        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (pending) return;
            const body = new FormData(form);
            if (event.submitter) body.set('step', event.submitter.value);
            busy(true);
            status.textContent = '';
            try {
                const response = await fetch(form.action, {
                    method: 'POST', body, headers: { Accept: 'application/json' }
                });
                if (!response.ok) throw new Error();
                const data = await response.json();
                input.value = saved = String(data.quantity);
                minus.disabled = data.quantity <= 1;
                plus.disabled = data.quantity >= 1000;
                row.querySelector('.basket-line').textContent = money(data.lineTotal);
                cart.querySelectorAll('[data-count]').forEach(label => {
                    label.textContent = data.count + (data.count === 1 ? ' item' : ' items');
                });
                document.querySelectorAll('.cart-badge').forEach(badge => badge.textContent = data.count);
                for (const key of ['subtotal', 'shipping', 'total']) {
                    cart.querySelectorAll('[data-' + key + ']').forEach(element => {
                        element.textContent = money(data[key]);
                    });
                }
                cart.querySelector('[data-feedback]').textContent = 'Cart updated. Total ' + money(data.total);
                if (nextPage) window.location.assign(nextPage);
            } catch {
                nextPage = null;
                input.value = saved;
                status.textContent = 'Could not confirm the quantity. Refresh the page to check your cart.';
                status.scrollIntoView({ block: 'nearest' });
            } finally {
                busy(false);
            }
        });
    });

    cart.querySelectorAll('.basket-remove').forEach(form => {
        form.addEventListener('submit', event => {
            if (pending) return event.preventDefault();
            if (!dialog.showModal) return;
            event.preventDefault();
            dialog.querySelector('p').textContent = form.closest('article').querySelector('h2').textContent.trim();
            dialog.returnValue = 'cancel';
            dialog.addEventListener('close', () => {
                if (dialog.returnValue === 'remove') form.submit();
            }, { once: true });
            dialog.showModal();
        });
    });
})();
