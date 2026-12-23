import defaultTheme from 'tailwindcss/defaultTheme';

const warna = (nama) => `hsl(var(--${nama}) / <alpha-value>)`;

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php', './resources/js/**/*.js'],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Geist Variable', ...defaultTheme.fontFamily.sans],
            },
            // Lebih besar dari bawaan Tailwind supaya nyaman dibaca; paling kecil 16px.
            fontSize: {
                xs: ['1rem', '1.375rem'],
                sm: ['1.125rem', '1.625rem'],
                base: ['1.25rem', '1.75rem'],
                lg: ['1.375rem', '1.875rem'],
                xl: ['1.5rem', '2rem'],
                '2xl': ['1.75rem', '2.25rem'],
                '3xl': ['2.125rem', '2.5rem'],
            },
            colors: {
                background: warna('background'),
                foreground: warna('foreground'),
                card: warna('card'),
                primary: { DEFAULT: warna('primary'), foreground: warna('primary-foreground') },
                muted: { DEFAULT: warna('muted'), foreground: warna('muted-foreground') },
                accent: warna('accent'),
                destructive: warna('destructive'),
                border: warna('border'),
                input: warna('input'),
                ring: warna('ring'),
                sidebar: warna('sidebar'),
            },
            borderColor: { DEFAULT: warna('border') },
            borderRadius: { lg: '0.625rem', xl: '0.875rem' },
        },
    },
};
