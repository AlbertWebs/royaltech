(() => {
    const header = document.querySelector('.store-header');
    const $ = selector => header.querySelector(selector);
    const all = selector => Array.from(header.querySelectorAll(selector));
    const search = $('#search input');
    const fullHint = search.placeholder;
    const phone = matchMedia('(max-width: 600px)');
    function updateHint() {
        search.placeholder = phone.matches ? 'Search products…' : fullHint;
    }
    phone.addEventListener('change', updateHint);
    updateHint();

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


    if (!document.querySelector('#catalog')) {
        function openCatalog(params) {
            const url = new URL($('#search').action);
            url.search = new URLSearchParams(params);
            location.assign(url);
        }
        all('[data-category]').forEach(button => {
            button.onclick = () => openCatalog({category: button.dataset.category});
        });
        $('#wishlist').onclick = () => openCatalog({wishlist: '1'});
    }
})();
