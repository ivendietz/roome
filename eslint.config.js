// eslint.config.js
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
                // Browser-Globals
                window: "readonly",
                document: "readonly",
                setTimeout: "readonly",
                clearTimeout: "readonly",
                setInterval: "readonly",
                clearInterval: "readonly",
                console: "readonly",
                // Node-Globals
                process: "readonly",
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
            "vue/no-v-html": "off",
            "@typescript-eslint/consistent-type-imports": [
                "warn",
                { prefer: "type-imports", disallowTypeAnnotations: false },
            ],
            "@typescript-eslint/no-unsafe-assignment": "off",
            "@typescript-eslint/no-unsafe-call": "off",
            "@typescript-eslint/no-unsafe-member-access": "off",
            "@typescript-eslint/no-unsafe-return": "off",
            "@typescript-eslint/no-floating-promises": "warn",
        },
    },
];
