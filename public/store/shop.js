(() => {
    const $ = selector => document.querySelector(selector);
    const all = selector => Array.from(document.querySelectorAll(selector));
    const products = all('article');
    const name = card => card.querySelector('h3').textContent;
    const catalog = $('#catalog');
    const saved = new Set();
    try {
        JSON.parse(localStorage.getItem('royaltech.saved') || '[]').forEach(id => saved.add(id));
    } catch { /* Keep session-only selections when storage is unavailable. */ }

    let timer;
    function notify(message) {
        clearTimeout(timer);
        const notice = $('#notice');
        notice.replaceChildren(message);
        timer = setTimeout(() => notice.replaceChildren(), 3000);
    }

    function confirmAddition(card) {
        const toast = $('#cart-confirmation').content.cloneNode(true);
        toast.querySelector('img').src = card.querySelector('.picture img').src;
        toast.querySelector('p').textContent = name(card);
        toast.querySelector('button').onclick = () => {
            clearTimeout(timer);
            $('#notice').replaceChildren();
        };
        notify(toast);
    }

    let category = '', wishlist = false, limit = 16;
    const search = $('#search input');
    const fullHint = search.placeholder;
    const phone = matchMedia('(max-width: 600px)');
    function updateHint() {
        search.placeholder = phone.matches ? 'Search products…' : fullHint;
    }
    phone.addEventListener('change', updateHint);
    updateHint();

    function render(reset = true) {
        if (reset) limit = 16;
        const query = search.value.trim().toLowerCase();
        const selected = all('aside button').find(button => button.dataset.category === category);
        $('.heading h2').textContent = wishlist ? 'Wishlist' : query ? 'Search results' : selected?.textContent.trim() || 'All Products';
        $('#clear').hidden = !(query || category || wishlist);
        $('#wishlist').setAttribute('aria-pressed', wishlist);
        all('aside button').forEach(button => button.setAttribute('aria-pressed', selected === button));
        const matches = products.filter(card => {
            card.hidden = true;
            return (!category || card.dataset.cat === category) && (!wishlist || saved.has(card.dataset.id))
                && query.split(/\s+/).every(word => name(card).toLowerCase().includes(word));
        });
        const sort = $('#sort').value;
        if (sort === 'az') matches.sort((a,b) => name(a).localeCompare(name(b)));
        if (sort === 'low' || sort === 'high') matches.sort((a,b) => (a.dataset.price - b.dataset.price) * (sort === 'low' ? 1 : -1));
        for (const card of matches.slice(0,limit)) {
            card.hidden = false;
            $('.grid').append(card);
        }
        $('#more').hidden = matches.length <= limit;
        $('#empty').hidden = matches.length > 0;
        $('#empty').textContent = wishlist ? 'Your wishlist is empty. Save products using the heart icon.' : 'No matching products. Try another category or search.';
    }

    function selectCategory(value = '', showSaved = false) {
        category = value;
        wishlist = showSaved;
        search.value = '';
        render();
        catalog.scrollIntoView();
    }
    all('[data-category]').forEach(button => button.onclick = () => selectCategory(button.dataset.category));
    $('#clear').onclick = () => selectCategory();
    $('#wishlist').onclick = () => selectCategory('', !wishlist);
    $('#sort').onchange = () => render();
    $('#more').onclick = () => { limit += 16; render(false); };
    $('#search').onsubmit = event => {
        event.preventDefault();
        category = '';
        wishlist = false;
        render();
        catalog.scrollIntoView();
    };
    search.oninput = () => { if (!search.value) render(); };

    function toggleMenu(open) {
        $('#links').classList.toggle('open', open);
        $('#toggle').setAttribute('aria-expanded', open);
    }
    $('#toggle').onclick = () => toggleMenu(!$('#links').classList.contains('open'));
    document.addEventListener('click', event => {
        all('details[open]').forEach(menu => {
            if (!menu.querySelector('summary').contains(event.target)) menu.open = false;
        });
        if (!event.target.closest('#toggle,#links summary')) toggleMenu(false);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            all('details[open]').forEach(menu => menu.open = false);
            toggleMenu(false);
        }
    });

    const slides = [
        [$('h1').innerHTML, $('.copy p').textContent],
        ['Laptop Hire for<br>Training, Meetings<br>&amp; Events', 'Choose the devices and rental period you need.'],
        ['Find the Right<br>Computer for<br>Your Team', 'Get help choosing a device before you buy.']
    ];
    let slide = 0;
    function showSlide(index) {
        slide = (index + slides.length) % slides.length;
        $('h1').innerHTML = slides[slide][0];
        $('.copy p').textContent = slides[slide][1];
        all('.dots button').forEach((dot,i) => dot.setAttribute('aria-pressed', i === slide));
    }
    $('.prev').onclick = () => showSlide(slide - 1);
    $('.next').onclick = () => showSlide(slide + 1);
    all('.dots button').forEach((dot,i) => dot.onclick = () => showSlide(i));

    function updateHeart(card) {
        const active = saved.has(card.dataset.id);
        const heart = card.querySelector('.save');
        heart.setAttribute('aria-pressed', active);
        heart.querySelector('i').className = active ? 'fa fa-heart' : 'fa fa-heart-o';
    }
    for (const card of products) {
        updateHeart(card);
        card.querySelector('.save').onclick = () => {
            const id = card.dataset.id;
            if (!saved.delete(id)) saved.add(id);
            try { localStorage.setItem('royaltech.saved', JSON.stringify([...saved])); }
            catch { notify('Wishlist available for this visit only.'); }
            updateHeart(card);
            if (wishlist) render(false);
        };
        const add = card.querySelector('[data-add]');
        add.onclick = async () => {
            if (add.disabled) return;
            all('[data-add]').forEach(button => button.disabled = true);
            try {
                const response = await fetch(add.dataset.add, {cache:'no-store', headers:{Accept:'application/json'}});
                if (!response.ok) throw Error();
                const data = await response.json();
                $('#count').textContent = data.cartCount;
                $('#total').textContent = 'KES ' + Number(data.cartTotal).toLocaleString('en-KE',{minimumFractionDigits:2});
                confirmAddition(card);
            } catch { notify('Unable to confirm. Check your cart before retrying.'); }
            finally { all('[data-add]').forEach(button => button.disabled = false); }
        };
    }

    render();
})();

// Keep the widget closed until the shopper asks for help.
const chat = document.querySelector('#chat');
chat.addEventListener('click', event => {
    const api = window.Tawk_API;
    if (!api?.showWidget || !api.maximize) return;
    event.preventDefault();
    api.onChatMinimized = () => api.hideWidget();
    api.showWidget();
    api.maximize();
});
