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
