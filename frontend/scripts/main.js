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

// → Bialetti im Header: Sprechblase «Bialetti näh?» per JavaScript zeigen, Klick führt zum Kontaktformular
const initBialetti = () => {
    const bialetti = document.querySelector('.bialetti');
    if (!bialetti) return;

    // Blase zeigen/verstecken = Klasse .is-active an- oder abschalten (Aussehen steht in main.css)
    const show = () => bialetti.classList.add('is-active');
    const hide = () => bialetti.classList.remove('is-active');

    // Maus drüber / weg
    bialetti.addEventListener('mouseenter', show);
    bialetti.addEventListener('mouseleave', hide);

    // Tastatur: mit Tab draufspringen zeigt die Blase auch
    bialetti.addEventListener('focus', show);
    bialetti.addEventListener('blur', hide);

    bialetti.addEventListener('click', (event) => {
        const url = new URL(bialetti.href);
        const form = document.querySelector(url.hash);
        const isTouch = !window.matchMedia('(hover: hover)').matches;

        // Formular ist auf dieser Seite: nicht neu laden, sondern sanft hinscrollen
        if (form && url.pathname === window.location.pathname) {
            event.preventDefault();
            show();
            form.scrollIntoView({ behavior: 'smooth' });
            history.replaceState(null, '', url.hash);
            setTimeout(hide, 1200);
            return;
        }

        // Handy/Tablet (kein Hover): Blase kurz zeigen, dann zur Seite mit dem Formular
        if (isTouch) {
            event.preventDefault();
            show();
            setTimeout(() => { window.location.href = bialetti.href; }, 700);
        }
    });
};

initBialetti();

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

// → Ansatz und Kompetenzen: Einträge gestaffelt einblenden, sobald sie ins Bild scrollen
const initApproachStagger = () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window)) return;

    // Modul => Elemente, die nacheinander erscheinen
    const groups = {
        approach: '.items > .item, :scope > .text',
        competencies: '.items > .item',
    };

    document.querySelectorAll('[data-module="approach"], [data-module="competencies"]').forEach((module) => {
        const elements = module.querySelectorAll(groups[module.dataset.module]);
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

// → Memory (Über mich): Paare finden, bei jedem Paar erscheint ein Fact
const initMemory = () => {
    document.querySelectorAll('[data-module="memory"]').forEach((module) => {
        const board = module.querySelector('.board');
        const cards = [...module.querySelectorAll('.card')];
        const facts = [...module.querySelectorAll('.fact')];
        const status = module.querySelector('.status');
        const restart = module.querySelector('.restart');
        if (!board || cards.length < 2) return;

        let open = [];
        let locked = false;
        let found = 0;
        const pairCount = cards.length / 2;

        const label = (card, index) => {
            const position = `Karte ${index + 1}`;
            if (card.classList.contains('is-matched')) return `${position}: ${card.dataset.label}, gefunden`;
            if (card.classList.contains('is-flipped')) return `${position}: ${card.dataset.label}`;
            return `${position}, verdeckt`;
        };
        const updateLabels = () => {
            [...board.children].forEach((card, index) => card.setAttribute('aria-label', label(card, index)));
        };

        const shuffle = () => {
            const order = [...cards];
            for (let i = order.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [order[i], order[j]] = [order[j], order[i]];
            }
            order.forEach((card) => board.appendChild(card));
        };

        const setFact = (fact, visible) => {
            fact.classList.toggle('is-found', visible);
            fact.querySelector('.fact-text').setAttribute('aria-hidden', String(!visible));
        };

        const reset = () => {
            open = [];
            locked = false;
            found = 0;
            cards.forEach((card) => {
                card.classList.remove('is-flipped', 'is-matched');
                card.removeAttribute('aria-disabled');
            });
            facts.forEach((fact) => setFact(fact, false));
            restart.hidden = true;
            status.textContent = '';
            shuffle();
            updateLabels();
        };

        cards.forEach((card) => {
            card.addEventListener('click', () => {
                if (locked || card.classList.contains('is-flipped')) return;

                card.classList.add('is-flipped');
                open.push(card);
                updateLabels();
                if (open.length < 2) {
                    status.textContent = `${card.dataset.label} aufgedeckt.`;
                    return;
                }

                const [first, second] = open;
                open = [];

                if (first.dataset.pair === second.dataset.pair) {
                    [first, second].forEach((c) => {
                        c.classList.add('is-matched');
                        c.setAttribute('aria-disabled', 'true');
                    });
                    const fact = facts.find((f) => f.dataset.pair === first.dataset.pair);
                    if (fact) setFact(fact, true);
                    found++;
                    updateLabels();

                    const text = fact ? `${fact.querySelector('.fact-label').textContent}: ${fact.querySelector('.fact-text').textContent}` : first.dataset.label;
                    if (found === pairCount) {
                        status.textContent = `Paar gefunden – ${text}. Alle Paare gefunden!`;
                        restart.hidden = false;
                    } else {
                        status.textContent = `Paar gefunden – ${text}.`;
                    }
                    return;
                }

                locked = true;
                status.textContent = `${second.dataset.label} – leider kein Paar.`;
                setTimeout(() => {
                    first.classList.remove('is-flipped');
                    second.classList.remove('is-flipped');
                    locked = false;
                    updateLabels();
                }, 1100);
            });
        });

        restart.addEventListener('click', () => {
            reset();
            board.firstElementChild.focus();
        });

        module.classList.add('is-ready');
        reset();
    });
};

initMemory();


// → Burger-Menü
function initBurger() {
    const burger = document.querySelector('.burger');
    const menu = document.querySelector('[data-layout="header"] .nav-container');

    if (!burger || !menu) {
        return;
    }

    burger.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('is-open');
        burger.setAttribute('aria-expanded', String(isOpen));
    });
}

initBurger();
