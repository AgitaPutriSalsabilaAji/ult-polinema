
import { animate, inView, stagger, hover } from 'motion';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.faq-page');

    if (!page) return;

    // Menghormati preferensi reduced motion pengguna
    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (prefersReducedMotion) return;

    // ==========================================
    // 1. ANIMASI HERO FAQ
    // ==========================================

    const heroTimeline = gsap.timeline({
        defaults: {
            ease: 'power3.out',
        },
    });

    heroTimeline
        .from('.faq-hero__eyebrow', {
            opacity: 0,
            y: 20,
            duration: 0.6,
        })
        .from('.faq-hero h1', {
            opacity: 0,
            y: 35,
            duration: 0.8,
        }, '-=0.3')
        .from('.faq-hero__description', {
            opacity: 0,
            y: 25,
            duration: 0.7,
        }, '-=0.4')
        .from('.faq-search', {
            opacity: 0,
            y: 25,
            duration: 0.7,
        }, '-=0.35');

    // ==========================================
    // 2. ANIMASI KATEGORI FAQ
    // ==========================================

    const categories = document.querySelector('.faq-categories');

    if (categories) {
        inView(categories, () => {
            const items = categories.querySelectorAll('.faq-category');

            animate(
                items,
                {
                    opacity: [0, 1],
                    y: [20, 0],
                },
                {
                    duration: 0.55,
                    delay: stagger(0.08),
                    ease: 'ease-out',
                }
            );
        }, {
            amount: 0.15,
            once: true,
        });

        // Efek hover kategori
        categories.querySelectorAll('.faq-category').forEach((item) => {
            hover(item, () => {
                const animation = animate(
                    item,
                    { y: -3 },
                    { duration: 0.2, ease: 'ease-out' }
                );

                return () => animation.stop();
            });
        });
    }

    // ==========================================
    // 3. ANIMASI JUDUL DAFTAR PERTANYAAN
    // ==========================================

    const faqHeading = document.querySelector('.faq-list__heading');

    if (faqHeading) {
        gsap.from(faqHeading, {
            scrollTrigger: {
                trigger: faqHeading,
                start: 'top 85%',
                once: true,
            },
            opacity: 0,
            y: 30,
            duration: 0.8,
            ease: 'power3.out',
        });
    }

    // ==========================================
    // 4. ANIMASI KARTU FAQ
    // ==========================================

    const faqAccordion = document.querySelector('.faq-accordion');

    if (faqAccordion) {
        inView(faqAccordion, () => {
            const cards = faqAccordion.querySelectorAll('.faq-card');

            if (!cards.length) return;

            animate(
                cards,
                {
                    opacity: [0, 1],
                    y: [25, 0],
                },
                {
                    duration: 0.6,
                    delay: stagger(0.1),
                    ease: 'ease-out',
                }
            );
        }, {
            amount: 0.08,
            once: true,
        });
    }

    // ==========================================
    // 5. ANIMASI BAGIAN BANTUAN
    // ==========================================

    const helpSection = document.querySelector('.faq-help__content');

    if (helpSection) {
        gsap.from(helpSection, {
            scrollTrigger: {
                trigger: helpSection,
                start: 'top 85%',
                once: true,
            },
            opacity: 0,
            y: 40,
            duration: 0.9,
            ease: 'power3.out',
        });
    }
});
