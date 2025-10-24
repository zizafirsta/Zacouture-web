/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.html",
    "./js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        cream: "#fdf6f0",     // dasar background
        brownie: "#5c4033",   // coklat elegan
        pink: "#d291bc"       // pink lembut
      },
      fontFamily: {
        sans: ["Poppins", "sans-serif"],
      }
    },
  },
  plugins: [],
}
