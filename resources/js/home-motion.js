const root = document.querySelector('[data-home]');

if (root) {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const nodes = root.querySelectorAll('[data-hero-item], [data-reveal]');

    if (!reduce) {
        nodes.forEach((node) => {
            node.style.opacity = '0';
        });

        import('gsap')
            .then(async ({ gsap }) => {
                const { ScrollTrigger } = await import('gsap/ScrollTrigger');
                gsap.registerPlugin(ScrollTrigger);

                const heroItems = root.querySelectorAll('[data-hero-item]');
                const heroMedia = root.querySelector('[data-hero-media] img');

                if (heroMedia) {
                    gsap.fromTo(heroMedia, { scale: 1.08 }, {
                        scale: 1,
                        duration: 1.8,
                        ease: 'power2.out',
                    });
                }

                if (heroItems.length) {
                    gsap.fromTo(heroItems, { autoAlpha: 0, y: 24 }, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 1.05,
                        stagger: 0.12,
                        ease: 'power3.out',
                        delay: 0.12,
                    });
                }

                root.querySelectorAll('[data-reveal]').forEach((node) => {
                    gsap.fromTo(node, { autoAlpha: 0, y: 32 }, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.9,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: node,
                            start: 'top 88%',
                            once: true,
                        },
                    });
                });
            })
            .catch(() => {
                nodes.forEach((node) => {
                    node.style.opacity = '';
                });
            });
    }
}
