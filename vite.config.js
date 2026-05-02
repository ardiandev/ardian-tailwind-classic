import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  base: './', // Relative paths
  plugins: [
    tailwindcss(),
  ],
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    rollupOptions: {
      input: 'src/index.js',
      output: {
        entryFileNames: 'js/app.js',
        assetFileNames: (assetInfo) => {
          const name = assetInfo.name || '';
          if (name.endsWith('.css')) {
            return 'css/app.[ext]';
          }
          // Put fonts in the SAME folder as CSS to make relative paths work perfectly
          return 'css/[name].[ext]';
        }
      }
    }
  }
});
