<script setup lang="ts">
import {computed} from "vue";

const props = defineProps<{
    max: number;
    use: number;
}>();

const isFull = computed(() => {
    return props.use >= props.max && props.max !== -1;
});

const isFree = computed(() => {
    return props.use <= 0 || props.max === -1;
});
</script>

<template>
    <div class="flex items-center space-x-2">
        <template v-if="isFull">
            <div class="w-3 h-3 rounded-full bg-full"></div>
            <span class="text-sm font-medium text-full">Max. Kapazität</span>
        </template>
        <template v-else-if="isFree">
            <div class="w-3 h-3 rounded-full bg-free"></div>
            <span class="text-sm font-medium text-free">Frei</span>
        </template>
        <template v-else>
            <div class="w-3 h-3 rounded-full bg-primary"></div>
            <span class="text-sm font-medium text-primary">{{ use }}/{{ max === -1 ? '∞' : max }} belegt</span>
        </template>
    </div>
</template>

<style scoped>

</style>
