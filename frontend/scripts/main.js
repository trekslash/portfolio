// → Eigener Cursor: violetter Punkt, über klickbaren Elementen ein grösserer Kreis
const initCursor = () => {
    // nur auf Geräten mit echter Maus, nicht bei "Bewegung reduzieren"
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const cursor = document.createElement('div');
    cursor.className = 'cursor';
    cursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursor);
    document.documentElement.classList.add('has-custom-cursor');

    const clickable = 'a, button, [role="button"], input[type="submit"], input[type="button"], label, select, summary, [data-cursor="hover"]';

    document.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') return;
        cursor.style.transform = `translate(${event.clientX}px, ${event.clientY}px)`;
        cursor.classList.add('is-visible');
        cursor.classList.toggle('is-hover', !!event.target.closest(clickable));
    });

    document.documentElement.addEventListener('mouseleave', () => cursor.classList.remove('is-visible'));
    document.addEventListener('pointerdown', () => cursor.classList.add('is-down'));
    document.addEventListener('pointerup', () => cursor.classList.remove('is-down'));
};

initCursor();

// → Filter auf der Seite «Alle Projekte»: blendet Projekte nach Projekttyp ein/aus
const initProjectFilter = () => {
    document.querySelectorAll('[data-module="all_projects"]').forEach((module) => {
        const buttons = module.querySelectorAll('[data-filter]');
        const projects = module.querySelectorAll('.projects > a');

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                const filter = button.dataset.filter;
                buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
                projects.forEach((project) => {
                    project.hidden = filter !== 'all' && project.dataset.type !== filter;
                });
            });
        });
    });
};

initProjectFilter();

// → Ansatz: Einträge und Text gestaffelt einblenden, sobald sie ins Bild scrollen
const initApproachStagger = () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window)) return;

    document.querySelectorAll('[data-module="approach"]').forEach((module) => {
        const elements = module.querySelectorAll('.items > .item, :scope > .text');
        if (!elements.length) return;

        elements.forEach((element, index) => {
            element.classList.add('stagger');
            element.style.setProperty('--stagger-index', index);
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                elements.forEach((element) => element.classList.add('is-visible'));
                observer.disconnect();
            });
        }, { threshold: 0.2 });

        observer.observe(module.querySelector('.items') || elements[0]);
    });
};

initApproachStagger();
