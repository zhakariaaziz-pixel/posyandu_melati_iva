/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/views/**/*.blade.php",
    "./public/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        melati: {
          50: '#EEF7F6',
          100: '#D4ECE9',
          200: '#AED9D4',
          500: '#1B7B73',
          600: '#136B64',
          700: '#0F5C56',
          800: '#0B4641',
          900: '#08322F',
        },
        amberwarm: {
          50: '#FDF6E9',
          100: '#FAE7C3',
          500: '#C98A1B',
          600: '#A87012',
        },
      },
      fontFamily: {
        sans: ['"Segoe UI"', 'system-ui', '-apple-system', 'Roboto', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
