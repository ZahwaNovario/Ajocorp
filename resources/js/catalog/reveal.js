import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { prefersReducedMotion } from './dom.js';

function resolveRoot() {
    return document.querySelector('[data-preview-root]')
        || document.querySelector('[data-catalog-preview]')
        || document.querySelector('main')
        || document.body;
}

export function initReveal(reducedMotion = prefersReducedMotion()) {
    if (reducedMotion) {
        return () => {};
    }

    const root = resolveRoot();
    const elements = Array.from(root.querySelectorAll('[data-reveal]'));

    if (!elements.length) {
        return () => {};
    }

    gsap.registerPlugin(ScrollTrigger);

    for (const element of elements) {
        const type = element.getAttribute('data-reveal') || 'fade-up';
        const delay = Number.parseFloat(element.getAttribute('data-reveal-delay') || '0') || 0;
        const duration = Number.parseFloat(element.getAttribute('data-reveal-duration') || '0.8') || 0.8;
        const ease = element.getAttribute('data-reveal-ease') || 'power3.out';

        const config = {
            duration,
            delay,
            ease,
            scrollTrigger: {
                trigger: element,
                start: 'top 85%',
                end: 'top 20%',
                toggleActions: 'play none none reverse',
            },
        };

        try {
            switch (type) {
                case 'fade-down':
                    gsap.from(element, { opacity: 0, y: -40, ...config });
                    break;

                case 'fade-left':
                    gsap.from(element, { opacity: 0, x: -40, ...config });
                    break;

                case 'fade-right':
                    gsap.from(element, { opacity: 0, x: 40, ...config });
                    break;

                case 'scale':
                    gsap.from(element, { opacity: 0, scale: 0.9, ...config });
                    break;

                case 'stagger-children': {
                    const children = element.children;

                    if (children.length) {
                        gsap.from(children, {
                            opacity: 0,
                            y: 30,
                            duration,
                            ease,
                            stagger: 0.08,
                            scrollTrigger: {
                                trigger: element,
                                start: 'top 85%',
                                toggleActions: 'play none none reverse',
                            },
                        });
                    }
                    break;
                }

                case 'blur':
                    gsap.from(element, { opacity: 0, filter: 'blur(8px)', ...config });
                    break;

                case 'slide-up':
                    gsap.from(element, { y: 60, ...config });
                    break;

                case 'fade-up':
                default:
                    gsap.from(element, { opacity: 0, y: 40, ...config });
                    break;
            }
        } catch (error) {
            console.error('[catalog-preview] reveal animation failed:', error);
        }
    }

    ScrollTrigger.refresh();

    const refreshOnLoad = () => ScrollTrigger.refresh();
    if (document.readyState === 'complete') {
        refreshOnLoad();
    } else {
        window.addEventListener('load', refreshOnLoad, { once: true });
    }

    return () => {
        window.removeEventListener('load', refreshOnLoad);
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
    };
}
