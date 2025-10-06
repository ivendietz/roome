<script setup lang="ts">
import { computed, type Component } from 'vue';

const props = defineProps<{
    type: 'button' | 'submit' | 'reset';
    disabled?: boolean;
    color?: string;
    icon?: Component;
}>();

defineEmits<{
    (e: 'click'): void
}>();

const bgClass = computed(() => {
    if(props.disabled) {
        return 'bg-dark/20';
    }
    return "bg-" + props.color;
});

const focusClass = computed(() => {
    return "focus:ring-" + props.color;
});

const hoverClass = computed(() => {
    return "hover:bg-" + props.color + '/90';
});
</script>

<template>
    <button
        :type="type"
        :disabled="disabled"
        :class="[
            'w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150',
            bgClass,
            focusClass,
            hoverClass,
            !disabled ? 'cursor-pointer' : 'cursor-not-allowed'
            ]"
        @click="!disabled ? $emit('click') : ''
    ">
        <component v-if="icon" :is="icon"></component>
        <slot />
    </button>
</template>
