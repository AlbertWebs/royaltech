(() => {
    const $ = selector => document.querySelector(selector);
    let timer;
    function notify(message) {
        clearTimeout(timer);
        const notice = $('#notice');
        notice.replaceChildren(message);
        timer = setTimeout(() => notice.replaceChildren(), 3000);
    }

    function confirmAddition(data) {
        const toast = $('#cart-confirmation').content.cloneNode(true);
        const image = toast.querySelector('img');
        image.src = image.dataset.base + data.image;
        toast.querySelector('p').textContent = data.name;
        toast.querySelector('button').onclick = () => {
            clearTimeout(timer);
            $('#notice').replaceChildren();
        };
        notify(toast);
    }

    window.storeNotice = notify;

    // Delegate clicks so related products cloned by the carousel also work.
    let pending = false;
    document.addEventListener('click', async event => {
        const add = event.target.closest('[data-add]');
        if (!add || pending) return;
        const url = new URL(add.dataset.add, document.baseURI);
        const quantity = add.closest('.purchase-row')?.querySelector('[name="quantity"]');
        if (quantity) {
            if (!/^[1-9]\d*$/.test(quantity.value) || Number(quantity.value) > 1000) {
                notify('Enter a quantity from 1 to 1,000.');
                quantity.focus();
                return;
            }
            url.searchParams.set('quantity', quantity.value);
        }

        pending = true;
        const buttons = document.querySelectorAll('[data-add]:enabled');
        const idleLabel = add.innerHTML;
        buttons.forEach(button => button.disabled = true);
        add.setAttribute('aria-busy', 'true');
        add.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Adding…';
        try {
            const response = await fetch(url, {cache: 'no-store', headers: {Accept: 'application/json'}});
            if (!response.ok) throw Error();
            const data = await response.json();
            $('#count').textContent = data.cartCount;
            const total = $('#total');
            if (total) total.textContent = 'KES ' + Number(data.cartTotal).toLocaleString('en-KE', {minimumFractionDigits: 2});
            confirmAddition(data);
        } catch {
            notify('Unable to confirm. Check your cart before retrying.');
        } finally {
            add.innerHTML = idleLabel;
            add.removeAttribute('aria-busy');
            buttons.forEach(button => button.disabled = false);
            pending = false;
        }
    });

    const save = $('[data-save]');
    if (!save) return;
    const id = save.dataset.save;
    let saved = new Set();
    try { saved = new Set(JSON.parse(localStorage.getItem('royaltech.saved') || '[]')); }
    catch { /* Session-only wishlist */ }
    function updateHeart() {
        const active = saved.has(id);
        save.setAttribute('aria-pressed', active);
        save.querySelector('i').className = active ? 'fa fa-heart' : 'fa fa-heart-o';
    }
    updateHeart();
    save.onclick = () => {
        if (!saved.delete(id)) saved.add(id);
        try { localStorage.setItem('royaltech.saved', JSON.stringify([...saved])); }
        catch { notify('Wishlist available for this visit only.'); }
        updateHeart();
    };
})();
