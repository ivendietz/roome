<script setup lang="ts">
import {computed} from "vue";

const props = defineProps<{
    color: string,
    label?: string;
}>();

const colorClass = computed(() => {
   return `bg-${props.color}-100 border border-${props.color}-400 text-${props.color}-700`;
});

</script>

<template>
    <div
         :class="['px-4 py-3 rounded relative', colorClass]"
         role="alert">
        <strong v-if="label" class="font-bold">{{ label }}:</strong>
        <span class="block sm:inline ml-2"><slot /></span>
    </div>
</template>
