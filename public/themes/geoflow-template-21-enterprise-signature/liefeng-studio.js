(() => {
    const atlas = document.querySelector('[data-lf-atlas]');
    if (!atlas) return;

    const search = atlas.querySelector('[data-lf-atlas-search]');
    const filters = [...atlas.querySelectorAll('[data-lf-atlas-filter]')];
    const cards = [...atlas.querySelectorAll('[data-lf-atlas-card]')];
    const count = atlas.querySelector('[data-lf-atlas-count]');
    const reset = atlas.querySelector('[data-lf-atlas-reset]');
    const empty = atlas.querySelector('[data-lf-atlas-empty]');
    const emptyReset = atlas.querySelector('[data-lf-atlas-empty-reset]');
    let activeGroup = '全部';

    const render = () => {
        const terms = search.value.trim().toLocaleLowerCase().split(/\s+/).filter(Boolean);
        let visibleCount = 0;

        cards.forEach((card) => {
            const matchesGroup = activeGroup === '全部' || card.dataset.group === activeGroup;
            const text = (card.dataset.search || '').toLocaleLowerCase();
            const visible = matchesGroup && terms.every((term) => text.includes(term));
            card.hidden = !visible;
            if (visible) visibleCount += 1;
        });

        filters.forEach((button) => {
            const selected = button.dataset.lfAtlasFilter === activeGroup;
            button.classList.toggle('is-active', selected);
            button.setAttribute('aria-pressed', String(selected));
        });
        count.textContent = `找到 ${visibleCount} 项能力`;
        reset.hidden = activeGroup === '全部' && search.value.trim() === '';
        empty.hidden = visibleCount !== 0;
    };

    const clear = () => {
        activeGroup = '全部';
        search.value = '';
        render();
    };

    search.addEventListener('input', render);
    filters.forEach((button) => button.addEventListener('click', () => {
        activeGroup = button.dataset.lfAtlasFilter;
        render();
    }));
    reset.addEventListener('click', clear);
    emptyReset.addEventListener('click', clear);

    document.addEventListener('keydown', (event) => {
        if (event.key !== '/' || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
        if (document.activeElement?.matches('input, textarea, select, [contenteditable]')) return;
        event.preventDefault();
        atlas.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        search.focus({ preventScroll: true });
    });
})();

(() => {
    const navGroups = [...document.querySelectorAll('[data-lf-nav-group]')];
    if (!navGroups.length) return;

    document.addEventListener('click', (event) => {
        navGroups.forEach((group) => {
            if (!group.contains(event.target)) group.open = false;
        });
    });
    navGroups.forEach((group) => {
        group.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            group.open = false;
            group.querySelector('summary')?.focus();
        });
    });
})();
