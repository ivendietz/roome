<script setup lang="ts">
defineProps<{
    label: string;
    value: string;
}>()
</script>

<template>
    <div class="flex justify-between items-center py-2">
        <label class="text-sm font-medium text-gray-500">{{ label }}:</label>
        <span class="text-sm font-semibold text-dark">{{ value }}</span>
    </div>
</template>
