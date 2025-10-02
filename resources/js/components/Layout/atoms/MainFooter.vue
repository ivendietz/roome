<script setup lang="ts">
defineProps<{
    appName: string,
}>();
</script>

<template>
    <footer class="bg-white mt-8 shadow-sm">
        <div class="container mx-auto py-4 px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
            &copy; 2025 {{ appName }}. Alle Rechte vorbehalten.
        </div>
    </footer>
</template>
