/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './templates/**/*.html',
    './parts/**/*.html',
    './blocks/**/*.php',
    './patterns/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        'base': '#FFFFFF',
        'contrast': '#111111',
        'accent-1': '#3B82F6',
        'accent-2': '#8B5CF6',
        'accent-3': '#10B981',
        'accent-4': '#6B7280',
        'accent-5': '#F3F4F6',
      },
      fontFamily: {
        'sans': ['-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Oxygen-Sans', 'Ubuntu', 'Cantarell', 'Helvetica Neue', 'sans-serif'],
        'serif': ['Georgia', 'Times New Roman', 'Times', 'serif'],
      },
      spacing: {
        'small': '1rem',
        'medium': '2rem',
        'large': '3rem',
        'x-large': '4rem',
      },
      maxWidth: {
        'content': '640px',
        'wide': '1280px',
      },
    },
  },
  plugins: [],
}
