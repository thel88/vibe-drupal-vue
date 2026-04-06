/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        ink: '#0f172a',
        mist: '#eef6ff',
        coral: '#ff7a59',
        sky: '#4f46e5',
        teal: '#0f766e',
        gold: '#f59e0b',
      },
      fontFamily: {
        display: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        body: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        float: '0 24px 80px rgba(15, 23, 42, 0.12)',
      },
      backgroundImage: {
        glow: 'radial-gradient(circle at top, rgba(79, 70, 229, 0.24), transparent 45%)',
      },
    },
  },
  plugins: [],
}
