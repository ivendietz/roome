<<<<<<< HEAD
// Importiere notwendige Module
import js from "@eslint/js";
import tsParser from "@typescript-eslint/parser";
import vueParser from "vue-eslint-parser";
import pluginVue from "eslint-plugin-vue";
import tsPlugin from "@typescript-eslint/eslint-plugin";

export default [
    // 1. Standard JavaScript-Regeln (Basis)
    js.configs.recommended,

    // 2. Allgemeine Ignorier-Regeln
    {
        ignores: [
            "public/build/**", 
            "vendor/**",
            "node_modules/**"
        ]
    },

    // 3. Konfiguration für TypeScript und JavaScript-Dateien (.ts, .js)
    // Wir laden die TS-Konfigurationen hier.
    tsPlugin.configs["eslint-recommended"], // Deaktiviert JS-Konflikte
    tsPlugin.configs.recommended,           // Empfohlene TS-Regeln

    {
        files: ["resources/js/**/*.ts", "resources/js/**/*.js"],
        
        languageOptions: {
            parser: tsParser,
            parserOptions: {
                ecmaVersion: 2022,
                sourceType: "module",
            },
            globals: { browser: true, es2020: true, node: true }
        },
        plugins: {
            "@typescript-eslint": tsPlugin,
        },
        rules: {
            // Eigene Regeln
            "@typescript-eslint/no-unused-vars": ["error", { "argsIgnorePattern": "^_" }],
            "no-unused-vars": "off", // Deaktiviert die JS-Regel
        },
    },

    // 4. Konfiguration für Vue-Dateien (.vue)
    // Wir laden hier nur die 'strongly-recommended', die oft die 'base' und 'essential' enthält.
    // Das verringert die Chance auf ein "undefined config" Element.
    pluginVue.configs["vue3-strongly-recommended"],

    {
        files: ["resources/js/**/*.vue"],
        
        languageOptions: {
            parser: vueParser, // Parsed die .vue Dateien
            parserOptions: {
                parser: tsParser, 
                ecmaVersion: 2022,
                sourceType: "module",
            },
            globals: { browser: true, es2020: true, node: true }
        },
        plugins: {
            vue: pluginVue // Plugin muss explizit registriert werden
        },
        rules: {
            // Eigene Vue-Regeln überschreiben
            "vue/multi-word-component-names": "off",
        }
    }
];
=======
import js from "@eslint/js";
import tseslint from "typescript-eslint";
import vue from "eslint-plugin-vue";
import vueParser from "vue-eslint-parser";

export default [
    {
        ignores: ["node_modules", "dist", "public", "vendor", "storage"],
    },

    js.configs.recommended,
    ...vue.configs["flat/recommended"],

    {
        files: ["resources/js/**/*.{ts,vue,js}"],
        languageOptions: {
            parser: vueParser,
            parserOptions: {
                parser: tseslint.parser,
                extraFileExtensions: [".vue"],
                project: ["./tsconfig.json"],
                tsconfigRootDir: new URL(".", import.meta.url).pathname,
                ecmaVersion: 2022,
                sourceType: "module",
            },
            globals: {
                window: "readonly",
                document: "readonly",
                setTimeout: "readonly",
                clearTimeout: "readonly",
                setInterval: "readonly",
                clearInterval: "readonly",
                process: "readonly",
                console: "readonly",
                Buffer: "readonly",
            },
        },
        plugins: {
            vue,
            "@typescript-eslint": tseslint.plugin,
        },
        rules: {
            "no-unused-vars": ["warn", { argsIgnorePattern: "^_" }],
            "vue/multi-word-component-names": "off",
        },
    },
];
>>>>>>> 65a7b8d25df167693490a8ef2ae061698943a544
