import './code-copy.js';

const menu = document.querySelector('.docs-menu');
const toggle = menu.querySelector('.docs-menu-toggle');
const wideLayout = window.matchMedia('(width >= 56rem)');
const nav = menu.querySelector('.docs-nav');
const currentChapter = nav.querySelector('[aria-current="page"]');

function revealChapter() {
    if (!menu.open || !currentChapter?.getClientRects().length) {
        return;
    }

    const chapter = currentChapter.getBoundingClientRect();
    const viewport = nav.getBoundingClientRect();
    if (chapter.top < viewport.top || chapter.bottom > viewport.bottom) {
        nav.scrollTop += chapter.top - viewport.top - 24;
    }
}

function syncMenu() {
    menu.open = wideLayout.matches;
    revealChapter();
}

menu.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !wideLayout.matches && menu.open) {
        event.preventDefault();
        menu.open = false;
        toggle.focus();
    }
});

document.addEventListener('pointerdown', event => {
    if (!wideLayout.matches && menu.open && !menu.contains(event.target)) {
        menu.open = false;
    }
});

syncMenu();
wideLayout.addEventListener('change', syncMenu);
menu.addEventListener('toggle', revealChapter);
