/** @type {import('tailwindcss').Config} */
// AM99 — Option B (editorial / fluid-style). Palette keeps AM99 gold; type is Hanken Grotesk + JetBrains Mono.
module.exports = {
  content: ['./**/*.php', './assets/js/**/*.js', '!./node_modules/**'],
  // btn() builds 'btn-' + variant at runtime, so list the variants here
  safelist: ['btn-ink', 'btn-gold', 'btn-light', 'btn-line', 'btn-line-light', 'btn-wa'],
  theme: {
    container: { center: true, screens: { '2xl': '1440px' } },
    extend: {
      colors: {
        ink: { DEFAULT: '#14181C', 900: '#0B1012', 800: '#1B2026', 700: '#252B32', 600: '#323941' },
        deep: '#0B1012',
        dusk: { DEFAULT: '#46535E', 300: '#9AA7B1', 400: '#7A8994', 500: '#5B6B78', 600: '#46535E' },
        paper: { DEFAULT: '#F2EFEA', 2: '#E8E3DA', 3: '#DCD5C9' },
        gold: { DEFAULT: '#D6B15B', 300: '#E6CB8C', 400: '#DDBD70', 600: '#B8913C', 700: '#94732B' },
      },
      fontFamily: {
        sans: ['"Hanken Grotesk"', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'Roboto', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
      },
      fontSize: {
        'display': ['clamp(2.5rem, 6vw, 6rem)', { lineHeight: '1', letterSpacing: '-0.035em' }],
        'stmt': ['clamp(1.85rem, 4.2vw, 4.25rem)', { lineHeight: '1.08', letterSpacing: '-0.03em' }],
        'h2': ['clamp(1.9rem, 3.6vw, 3.5rem)', { lineHeight: '1.06', letterSpacing: '-0.028em' }],
        'h3': ['clamp(1.35rem, 2vw, 1.85rem)', { lineHeight: '1.15', letterSpacing: '-0.02em' }],
        'label': ['0.6875rem', { lineHeight: '1.2', letterSpacing: '0.12em' }],
      },
      transitionTimingFunction: { 'expo': 'cubic-bezier(0.16, 1, 0.3, 1)' },
      maxWidth: { '8xl': '1440px' },
    },
  },
  plugins: [],
};
