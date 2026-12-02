import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    prefix: 'tw-',
    important: '.storefront-body',
    corePlugins: {
        preflight: false,
    },
    content: [
        './resources/views/index.blade.php',
        './resources/views/contact_us.blade.php',
        './resources/views/legal.blade.php',
        './resources/views/terms.blade.php',
        './resources/views/policy.blade.php',
        './resources/views/components/web/**/*.blade.php',
        './resources/views/components/account/**/*.blade.php',
        './resources/views/components/branding/**/*.blade.php',
        './resources/views/components/seo/**/*.blade.php',
        './resources/views/product/**/*.blade.php',
        './resources/views/cart/**/*.blade.php',
        './resources/views/checkout/**/*.blade.php',
        './resources/views/auth/**/*.blade.php',
        './resources/views/account/**/*.blade.php',
        './resources/views/guides/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                vanta: {
                    bg: 'var(--bg)',
                    raised: 'var(--bg-raised)',
                    card: 'var(--bg-card)',
                    photo: 'var(--bg-photo)',
                    line: 'var(--line)',
                    text: 'var(--text)',
                    muted: 'var(--muted)',
                    accent: 'var(--accent)',
                    danger: 'var(--danger)',
                },
            },
            fontFamily: {
                sans: ['Cairo', ...defaultTheme.fontFamily.sans],
                display: ['El Messiri', 'Cairo', ...defaultTheme.fontFamily.serif],
            },
            fontSize: {
                kicker: ['0.72rem', { lineHeight: '1.4', letterSpacing: '0.22em', fontWeight: '600' }],
            },
            maxWidth: {
                page: '90rem',
            },
            transitionDuration: {
                menu: '280ms',
            },
            zIndex: {
                header: '1040',
                shade: '1100',
                drawer: '1200',
                search: '1210',
            },
        },
    },
    plugins: [
        function vantaState({ addVariant }) {
            addVariant('scrolled', '&.is-scrolled');
            addVariant('opened', '&.is-open');
            addVariant('menu-open', '.is-open &');
            addVariant('fold-open', '.is-open > &');
        },
    ],
};
