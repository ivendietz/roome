<script setup lang="ts">
import { defineProps, defineEmits, withDefaults } from 'vue';

const props = defineProps<{
    type?: 'text' | 'email' | 'password' | 'number' | 'tel' | 'url' | 'search';
    modelValue: string | number;
    label: string;
    placeholder?: string;
    options: {key: string, label: string}[];
    disabled?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string | number): void;
    (e: 'change', value: string | number): void;
}>();

const handleChange = (event: Event) => {
    if(props.disabled) return;
    const value = (event.target as HTMLInputElement).value;
    emit('update:modelValue', value);
    emit('change', value);
};
</script>

<template>
    <div>
        <label for="input-field" class="block text-sm font-medium text-gray-700 mb-1">{{ label }}</label>
        <select
            :value="modelValue"
            :disabled="disabled"
            @input="handleChange"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
            :class="{ 'bg-gray-50 opacity-70': disabled }">
            <option v-if="placeholder" value="" selected disabled>{{placeholder}}</option>
            <option v-for="option in options"
                    :key="option.key"
                    :value="option.key">
                {{ option.label }}
            </option>
        </select>
    </div>
</template>
