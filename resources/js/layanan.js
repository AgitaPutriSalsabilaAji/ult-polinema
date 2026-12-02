import { animate, inView, stagger, hover } from 'motion';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

import { initializeServiceSearch } from './beranda.js';

document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.layanan-page');
    if (!page) return;

    const searchForm = page.querySelector('.search-form');
    const searchInput = searchForm ? searchForm.querySelector('input[name="q"]') : null;

    if (searchInput) {
        searchInput.setAttribute('aria-label', 'Cari layanan');
    }

    const autocomplete = page.querySelector('#serviceListSearchResults');
    const autocompleteEmpty = autocomplete?.querySelector('.service-search-empty');

    if (searchForm && searchInput && autocomplete) {
        initializeServiceSearch({
            form: searchForm,
            input: searchInput,
            dropdown: autocomplete,
            emptyMessage: autocompleteEmpty,
        });
    }

    page.querySelectorAll('.category-tabs a').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');
            if (!href) return;

            const targetUrl = new URL(href, window.location.href);
            targetUrl.searchParams.delete('q');

            if (searchInput) {
                searchInput.value = '';
            }

            event.preventDefault();
            window.location.assign(targetUrl.toString());
        });
    });
});

    // =========================================
    // GSAP - JUDUL DAN DESKRIPSI
    // =========================================

    const introTitle = page.querySelector('.intro h1');
    const introDescription = page.querySelector('.intro p');

    if (introTitle) {
        gsap.fromTo(introTitle,
            {
                y: 30,
                opacity: 0,
            },
            {
                y: 0,
                opacity: 1,
                duration: 0.8,
                ease: 'power3.out',
            }
        );
    }

    if (introDescription) {
        gsap.fromTo(introDescription,
            {
                y: 20,
                opacity: 0,
            },
            {
                y: 0,
                opacity: 1,
                duration: 0.7,
                delay: 0.15,
                ease: 'power3.out',
            }
        );
    }

    // =========================================
    // GSAP - SEARCH BAR
    // =========================================

    const search = page.querySelector('.search-form');

    if (search) {
        gsap.fromTo(search,
            {
                y: 25,
                opacity: 0,
            },
            {
                y: 0,
                opacity: 1,
                duration: 0.75,
                delay: 0.2,
                ease: 'power3.out',
            }
        );
    }

    // =========================================
    // MOTION - CATEGORY TABS
    // =========================================

    const categoryTabs = page.querySelectorAll('.category-tabs a');

    if (categoryTabs.length) {
        inView(
            page.querySelector('.category-tabs'),
            () => {
                animate(
                    categoryTabs,
                    {
                        opacity: [0, 1],
                        y: [15, 0],
                    },
                    {
                        duration: 0.5,
                        delay: stagger(0.08),
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            },
            { once: true }
        );
    }

    // =========================================
    // MOTION - SERVICE CARDS
    // =========================================

    const serviceGrid = page.querySelector('.service-grid');
    const serviceCards = page.querySelectorAll('.service-card');

    if (serviceGrid && serviceCards.length) {
        inView(
            serviceGrid,
            () => {
                animate(
                    serviceCards,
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
                amount: 0.1,
            }
        );
    }

    // =========================================
    // MOTION - CARD HOVER
    // =========================================

    serviceCards.forEach((card) => {
        hover(card, (element) => {
            const animation = animate(
                element,
                {
                    y: -5,
                    boxShadow: '0 14px 30px rgba(41, 33, 111, 0.10)',
                },
                {
                    duration: 0.25,
                    ease: 'ease-out',
                }
            );

            return () => {
                animation.stop();

                animate(
                    element,
                    {
                        y: 0,
                        boxShadow: '0 0px 0px rgba(41, 33, 111, 0)',
                    },
                    {
                        duration: 0.25,
                        ease: 'ease-out',
                    }
                );
            };
        });
    });

    // =========================================
    // GSAP - PAGINATION
    // =========================================

    const pagination = page.querySelector('.pagination');

    if (pagination) {
        gsap.fromTo(pagination,
            {
                y: 20,
                opacity: 0,
            },
            {
                y: 0,
                opacity: 1,
                duration: 0.65,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: pagination,
                    start: 'top 92%',
                    once: true,
                },
            }
        );
    }
