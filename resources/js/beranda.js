
import Lenis from 'lenis';
import { animate, inView, hover, stagger } from 'motion';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// =====================================================
// 1. LENIS - SMOOTH SCROLL
// =====================================================

const lenis = new Lenis({
    duration: 1.1,
    smoothWheel: true,
    wheelMultiplier: 0.9,
    touchMultiplier: 1.5,
    anchors: true,
});

lenis.on('scroll', ScrollTrigger.update);

gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
});

gsap.ticker.lagSmoothing(0);

// =====================================================
// 2. SEARCH SERVICE - FITUR PENCARIAN LAMA
// =====================================================

const normalizeText = (value) => value
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLocaleLowerCase('id-ID');

export function initializeServiceSearch({
    form,
    input,
    dropdown,
    emptyMessage,
    optionSelector = '[data-service-option]',
    searchText = (option) => option.dataset.name || option.textContent,
    onEmptySubmit = null,
}) {
    if (!form || !input || !dropdown || !emptyMessage) return;

    const options = Array.from(dropdown.querySelectorAll(optionSelector));
    let activeOptionIndex = -1;

    const matchingOptions = () => options.filter(
        (option) => !option.hidden && !option.classList.contains('d-none')
    );

    const closeDropdown = () => {
        dropdown.classList.add('d-none');
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        activeOptionIndex = -1;

        options.forEach((option) => {
            option.setAttribute('aria-selected', 'false');
        });
    };

    const updateDropdown = () => {
        const query = normalizeText(input.value.trim());

        if (!query) {
            options.forEach((option) => {
                option.hidden = false;
                option.classList.remove('d-none');
            });

            emptyMessage.classList.add('d-none');
            closeDropdown();

            return [];
        }

        const matches = [];

        options.forEach((option) => {
            const isMatch = normalizeText(
                searchText(option).trim()
            ).includes(query);

            option.hidden = !isMatch;
            option.classList.toggle('d-none', !isMatch);
            option.setAttribute('aria-selected', 'false');

            if (isMatch) matches.push(option);
        });

        emptyMessage.classList.toggle('d-none', matches.length > 0);
        dropdown.classList.remove('d-none');

        input.setAttribute('aria-expanded', 'true');
        input.removeAttribute('aria-activedescendant');

        activeOptionIndex = -1;

        return matches;
    };

    const setActiveOption = (index) => {
        const visibleOptions = matchingOptions();

        if (visibleOptions.length === 0) return;

        activeOptionIndex = (
            index + visibleOptions.length
        ) % visibleOptions.length;

        options.forEach((option) => {
            option.setAttribute(
                'aria-selected',
                String(option === visibleOptions[activeOptionIndex])
            );
        });

        const activeOption = visibleOptions[activeOptionIndex];

        if (!activeOption.id) {
            activeOption.id = `service-option-${activeOptionIndex}`;
        }

        input.setAttribute('aria-activedescendant', activeOption.id);

        activeOption.scrollIntoView({
            block: 'nearest',
            behavior: 'auto',
        });
    };

    input.addEventListener('input', updateDropdown);
    input.addEventListener('focus', updateDropdown);

    input.addEventListener('keydown', (event) => {
        const visibleOptions = matchingOptions();

        if (event.key === 'Escape') {
            closeDropdown();
        } else if (
            event.key === 'ArrowDown' &&
            !dropdown.classList.contains('d-none')
        ) {
            event.preventDefault();
            setActiveOption(activeOptionIndex + 1);
        } else if (
            event.key === 'ArrowUp' &&
            !dropdown.classList.contains('d-none')
        ) {
            event.preventDefault();

            setActiveOption(
                activeOptionIndex < 0
                    ? visibleOptions.length - 1
                    : activeOptionIndex - 1
            );
        }
    });

    dropdown.addEventListener('pointerover', (event) => {
        const option = event.target.closest(optionSelector);

        if (
            !option ||
            option.hidden ||
            option.classList.contains('d-none')
        ) return;

        setActiveOption(matchingOptions().indexOf(option));
    });

    dropdown.addEventListener('click', (event) => {
        if (event.target.closest(optionSelector)) {
            closeDropdown();
        }
    });

    form.addEventListener('submit', (event) => {
        const selectedIndex = activeOptionIndex;
        const matches = updateDropdown();

        if (matches.length > 0) {
            event.preventDefault();

            const selectedOption = selectedIndex < 0
                ? matches[0]
                : matches[selectedIndex];

            window.location.assign(selectedOption.href);

            return;
        }

        onEmptySubmit?.(event, input.value.trim());
    });

    document.addEventListener('click', (event) => {
        if (
            !form.contains(event.target) &&
            !dropdown.contains(event.target)
        ) {
            closeDropdown();
        }
    });
}

// =====================================================
// 3. GSAP + SCROLLTRIGGER - JUDUL PER KATA
// =====================================================

function splitHeadingWords(element) {
    if (!element || element.dataset.wordsSplit === 'true') return [];

    const originalText = element.textContent.trim();

    element.setAttribute('aria-label', originalText);
    element.dataset.wordsSplit = 'true';

    const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT
    );

    const textNodes = [];

    while (walker.nextNode()) {
        textNodes.push(walker.currentNode);
    }

    const wordElements = [];

    textNodes.forEach((textNode) => {
        const parts = textNode.textContent.split(/(\s+)/);
        const fragment = document.createDocumentFragment();

        parts.forEach((part) => {
            if (!part) return;

            if (/^\s+$/.test(part)) {
                fragment.appendChild(
                    document.createTextNode(part)
                );

                return;
            }

            const word = document.createElement('span');

            word.className = 'gsap-word';
            word.textContent = part;
            word.setAttribute('aria-hidden', 'true');

            fragment.appendChild(word);
            wordElements.push(word);
        });

        textNode.parentNode.replaceChild(fragment, textNode);
    });

    return wordElements;
}

function initializeHeadingAnimations() {
    const headings = document.querySelectorAll(
        '.section-heading, .hero-section h1'
    );

    headings.forEach((heading) => {
        const words = splitHeadingWords(heading);

        if (!words.length) return;

        const isHero = heading.closest('.hero-section');

        if (isHero) {
            gsap.fromTo(words,
                {
                    yPercent: 110,
                    opacity: 0,
                },
                {
                    yPercent: 0,
                    opacity: 1,
                    duration: 0.85,
                    stagger: 0.12,
                    ease: 'power3.out',
                    delay: 0.2,
                }
            );

            return;
        }

        gsap.fromTo(words,
            {
                yPercent: 110,
                opacity: 0,
            },
            {
                yPercent: 0,
                opacity: 1,
                duration: 0.7,
                stagger: 0.09,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });
}

// =====================================================
// GSAP - HERO ILLUSTRATION ANIMATION
// =====================================================

function initializeHeroImageAnimation() {
    const heroImage = document.querySelector('.hero-illustration');

    if (!heroImage) return;

    const timeline = gsap.timeline({
        defaults: {
            ease: 'power3.out',
        },
    });

    // Animasi masuk gambar
    timeline.fromTo(
        heroImage,
        {
            x: 100,
            y: 25,
            opacity: 0,
            scale: 0.85,
        },
        {
            x: 0,
            y: 0,
            opacity: 1,
            scale: 1,
            duration: 1.2,
            delay: 0.3,
        }
    );

    // Animasi mengambang setelah gambar muncul
    gsap.to(heroImage, {
        y: -10,
        duration: 2.5,
        ease: 'sine.inOut',
        repeat: -1,
        yoyo: true,
        delay: 1.5,
    });
}

// =====================================================
// 4. MOTION - CARD ENTRANCE ANIMATION
// =====================================================

function initializeCardEntrance() {
    const cardGroups = [
        {
            container: '.service-list',
            cards: '.service-item',
        },
        {
            container: '.category-grid',
            cards: '.category-grid > div',
        },
        {
            container: '.steps-grid',
            cards: '.step-item',
        },
        {
            container: '.contact-grid',
            cards: '.contact-grid > div',
        },
    ];

    cardGroups.forEach(({ container, cards }) => {
        const parent = document.querySelector(container);

        if (!parent) return;

        const elements = parent.querySelectorAll(cards);

        if (!elements.length) return;

        inView(
            parent,
            () => {
                animate(
                    elements,
                    {
                        opacity: [0, 1],
                        y: [35, 0],
                        scale: [0.97, 1],
                    },
                    {
                        duration: 0.7,
                        delay: stagger(0.1),
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            },
            {
                once: true,
                amount: 0.12,
            }
        );
    });
}

// =====================================================
// 5. MOTION - HOVER ANIMATION
// =====================================================

function initializeCardHover() {
    const cards = document.querySelectorAll(
        '.service-link, .category-card, .step-card, .contact-card'
    );

    cards.forEach((card) => {
        hover(card, (element) => {
            const enterAnimation = animate(
                element,
                {
                    y: -6,
                    scale: 1.015,
                    boxShadow: '0 14px 30px rgba(41, 33, 111, 0.10)',
                },
                {
                    duration: 0.25,
                    ease: 'ease-out',
                }
            );

            return () => {
                enterAnimation.stop();

                animate(
                    element,
                    {
                        y: 0,
                        scale: 1,
                        boxShadow: '0 0px 0px rgba(41, 33, 111, 0)',
                    },
                    {
                        duration: 0.3,
                        ease: 'ease-out',
                    }
                );
            };
        });
    });
}

// =====================================================
// 6. INISIALISASI SELURUH FITUR
// =====================================================

document.addEventListener('DOMContentLoaded', () => {

    // Pencarian layanan
    const searchForm = document.getElementById('serviceSearchForm');
    const searchInput = document.getElementById('serviceSearch');
    const searchResults = document.getElementById('serviceSearchResults');
    const searchEmpty = searchResults?.querySelector(
        '.service-search-empty'
    );

    if (searchForm && searchInput && searchResults) {
        initializeServiceSearch({
            form: searchForm,
            input: searchInput,
            dropdown: searchResults,
            emptyMessage: searchEmpty,
            searchText: (option) => option.textContent,

            onEmptySubmit: (event, query) => {
                event.preventDefault();

                if (!query) {
                    lenis.scrollTo('#layanan', {
                        offset: -82,
                        duration: 1.1,
                    });
                }
            },
        });
    }

    // Tutup navigasi mobile setelah tautan dipilih
    document.querySelectorAll('#mainNav .nav-link').forEach((link) => {
        link.addEventListener('click', () => {
            const nav = document.getElementById('mainNav');

            if (
                nav &&
                nav.classList.contains('show') &&
                window.bootstrap
            ) {
                window.bootstrap.Collapse
                    .getOrCreateInstance(nav)
                    .hide();
            }
        });
    });

    // Hormati preferensi reduced motion
    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (!reduceMotion) {
        initializeHeadingAnimations();
        initializeHeroImageAnimation();
        initializeCardEntrance();
        initializeCardHover();
    }

    // Refresh posisi ScrollTrigger setelah halaman dimuat
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });
});
