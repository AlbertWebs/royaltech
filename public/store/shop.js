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

    const grid = $('.grid');
    const more = $('#more');
    const count = $('#catalog-count');
    // Six cards fill two desktop rows or three mobile rows.
    const batchSize = 6;
    let category = '', wishlist = false, matches = [], shown = 0;

    function appendProducts(amount = batchSize) {
        const batch = matches.slice(shown, shown + amount);
        for (const card of batch) {
            card.hidden = false;
            grid.append(card);
        }
        shown += batch.length;
        count.hidden = matches.length === 0;
        count.textContent = `Showing ${shown} of ${matches.length} ${matches.length === 1 ? 'product' : 'products'}`;
        more.hidden = shown === matches.length;
    }

    const search = $('#search input');
    function render(reset = true) {
        const limit = reset ? batchSize * 2 : shown;
        const query = search.value.trim().toLowerCase();
        const selected = all('aside button').find(button => button.dataset.category === category);
        $('.heading h2').textContent = wishlist ? 'Wishlist' : query ? 'Search results' : selected?.textContent.trim() || 'All Products';
        $('#clear').hidden = !(query || category || wishlist);
        $('#wishlist').setAttribute('aria-pressed', wishlist);
        all('aside button').forEach(button => button.setAttribute('aria-pressed', selected === button));
        matches = products.filter(card => {
            card.hidden = true;
            return (!category || card.dataset.cat === category) && (!wishlist || saved.has(card.dataset.id))
                && query.split(/\s+/).every(word => name(card).toLowerCase().includes(word));
        });
        const sort = $('#sort').value;
        if (sort === 'az') matches.sort((a,b) => name(a).localeCompare(name(b)));
        if (sort === 'low' || sort === 'high') matches.sort((a,b) => (a.dataset.price - b.dataset.price) * (sort === 'low' ? 1 : -1));
        shown = 0;
        appendProducts(limit);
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
    more.onclick = () => appendProducts();
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            if (entries.some(entry => entry.isIntersecting) && !more.hidden) appendProducts();
        }, {rootMargin: '0px 0px 300px'});
        observer.observe(more);
    }
    $('#search').onsubmit = event => {
        event.preventDefault();
        category = '';
        wishlist = false;
        render();
        catalog.scrollIntoView();
    };
    search.oninput = () => { if (!search.value) render(); };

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
        const image = card.querySelector('.picture img');
        function finishImage() {
            image.classList.remove('loading');
            if (!image.naturalWidth) image.alt = 'Image unavailable';
        }
        if (image.complete) finishImage();
        else {
            image.classList.add('loading');
            image.onload = image.onerror = finishImage;
        }
        updateHeart(card);
        card.querySelector('.save').onclick = () => {
            const id = card.dataset.id;
            if (!saved.delete(id)) saved.add(id);
            try { localStorage.setItem('royaltech.saved', JSON.stringify([...saved])); }
            catch { window.storeNotice('Wishlist available for this visit only.'); }
            updateHeart(card);
            if (wishlist) render(false);
        };

    }

    const params = new URLSearchParams(location.search);
    search.value = params.get('q') || '';
    category = params.get('category') || '';
    wishlist = params.get('wishlist') === '1';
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
