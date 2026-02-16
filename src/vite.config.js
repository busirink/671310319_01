
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
export default defineConfig({
   server: {
       host: '0.0.0.0',
       hmr: {
           host: 'localhost',
        //    host: "turner-inhibitory-alida.ngrok-free.dev",
           protocol: 'ws',
           port: 5173,
       },
       strictPort: true,
       port: 5173,
       watch: {
           usePolling: true,
           interval: 100,
           ignored: ['**/node_modules/**', '**/vendor/**'],
       },
   },
   plugins: [
       laravel({
           input: ["resources/scss/app.scss", "resources/js/app.js"],
           refresh: true,
       }),
       vue({
           template: {
               transformAssetUrls: {
                   base: null,
                   includeAbsolute: false,
               },
           },
       }),
   ],
});

