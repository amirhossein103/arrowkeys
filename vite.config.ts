import { defineConfig } from "vite";
import { resolve } from "node:path";
import tailwindcss from '@tailwindcss/vite';
/**
 * Modern Vite config for WordPress Hybrid Themes
 * Forces WP globals (@wordpress/*) and React to use window.wp/window.React
 */
export default defineConfig(({command, mode}) => {
    const isDev = command === "serve";
    let base: string;
    if (isDev) {
        base = "http://127.0.0.1:5173/";
    } else if (mode === "localhost") {
        base = "/05/wp-content/themes/arrowkeys/assets/dist/";
    }else if (mode === "localhome") {
        base = "/05/wp-content/themes/arrowkeys/assets/dist/";
    }  else {
        base = "/wp-content/themes/arrowkeys/assets/dist/"; // production
    }
    return {
        base: base,
        plugins: [
            tailwindcss(),
        ],
        publicDir: false,
        //publicDir: resolve(__dirname, "assets/static"),

        build: {
            outDir: "assets/dist",
            emptyOutDir: true,
            manifest: true,
            rollupOptions: {
                input: {
                    theme: resolve(import.meta.dirname, "assets/src/ts/main.ts"),
                    dashboard: resolve(import.meta.dirname, "assets/src/ts/dashboard.ts"),
                },
                output: {
                    entryFileNames: "js/[name].[hash].js",
                    chunkFileNames: "js/chunks/[name].[hash].js",
                    assetFileNames: (assetInfo) => {
                        const names = (assetInfo as any).names as string[] | undefined;
                        const first = names?.[0] ?? "";
                        if (first.endsWith(".css")) return "css/[name].[hash][extname]";
                        return "assets/[name].[hash][extname]";
                    },
                },
            },
        },
        server: {
            host: "127.0.0.1",
            port: 5173,
            strictPort: true,

            origin: "http://127.0.0.1:5173",

            cors: {
                origin: "http://localhost",
            },
        },
    };
});
