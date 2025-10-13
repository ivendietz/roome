<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    modelValue: boolean;
    color?: string;
    disabled?: boolean;
}>();

const emit = defineEmits<{
    (_e: 'update:modelValue', _value: boolean): void;
    (_e: 'change', _value: boolean): void;
}>();

const trackClasses = computed(() => {
    if (props.modelValue) {
        return `bg-${props.color}`;
    }
    return 'bg-gray-300';
});
const handleChange = (event: Event) => {
    if (props.disabled) return;
    const isChecked = (event.target as HTMLInputElement).checked;
    emit('update:modelValue', isChecked);
    emit('change', isChecked);
};
</script>

<template>
  <div class="flex items-center justify-between py-2">
    <label
      v-if="$slots"
      class="text-sm font-medium text-gray-700"
    ><slot /></label>
    <label class="flex items-center cursor-pointer">
      <div class="relative">
        <input
          type="checkbox"
          :checked="modelValue"
          class="sr-only toggle-switch"
          @change="handleChange"
        >
        <!-- Schienen-Hintergrund wird bei Aktivität Orange -->
        <div :class="['block w-14 h-8 rounded-full transition-colors duration-200', trackClasses]" />
        <!-- Dot (Kugel) bleibt weiß und bewegt sich -->
        <div :class="['toggle-dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full shadow', modelValue ? 'translate-x-full' : '']" />
      </div>
    </label>
  </div>
</template>
<style scoped>
.toggle-dot {
    transition: transform 0.2s ease-in-out;
}
</style>
