import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  const drupalBaseUrl = env.VITE_DRUPAL_BASE_URL || ''

  return {
    base: './',
    plugins: [vue()],
    server: {
      host: '0.0.0.0',
      port: 5173,
      proxy: drupalBaseUrl
        ? {
            '/api': {
              target: drupalBaseUrl,
              changeOrigin: true,
              secure: false,
            },
          }
        : undefined,
    },
    build: {
      outDir: '../themes/custom/vibe_landing/dist',
      emptyOutDir: true,
      cssCodeSplit: false,
      sourcemap: false,
      rollupOptions: {
        output: {
          entryFileNames: 'app.js',
          chunkFileNames: 'chunks/[name].js',
          assetFileNames: ({ names = [] }) => {
            const name = names[0] || ''
            if (name.endsWith('.css')) {
              return 'app.css'
            }
            return 'assets/[name][extname]'
          },
        },
      },
    },
  }
})
