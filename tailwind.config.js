module.exports = {
  content: [
    './public/**/*.php',
    './app/views/**/*.php'
  ],
  theme: {
    extend: {
      colors: {
        navy: {
          50: '#f3f7fc',
          100: '#e5eef8',
          200: '#c6d9ee',
          300: '#98bade',
          400: '#6495c9',
          500: '#4175b1',
          600: '#305d95',
          700: '#294b78',
          800: '#1d3a5f',
          900: '#102844',
          950: '#081a2f'
        },
        accent: {
          50: '#ecfeff',
          100: '#cffafe',
          200: '#a5f3fc',
          300: '#67e8f9',
          400: '#22d3ee',
          500: '#06b6d4',
          600: '#0891b2',
          700: '#0e7490'
        }
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        display: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif']
      },
      boxShadow: {
        soft: '0 12px 32px -14px rgba(8, 26, 47, 0.22)',
        card: '0 1px 2px rgba(16, 40, 68, 0.06), 0 12px 32px -18px rgba(16, 40, 68, 0.28)'
      }
    }
  },
  plugins: []
};
