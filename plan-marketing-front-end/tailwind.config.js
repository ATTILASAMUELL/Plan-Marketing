/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#42b983',
          dark: '#35a372',
          light: '#e8f5e9',
        },
      },
    },
  },
  plugins: [],
}

