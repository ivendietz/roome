<script setup lang="ts">
import {useDialog} from "@components/Dialog/useDialog";

const { dialogProps } = useDialog();
</script>

<template>
    <div class="flex flex-col items-center justify-center p-8">
        <svg
            class="w-24 h-24 text-green-600 animate-icon-pulse"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>

        <p class="font-bold text-2xl text-gray-800 mt-4">
            {{dialogProps.message || 'Erfolgreich!'}}
        </p>
    </div>
</template>
