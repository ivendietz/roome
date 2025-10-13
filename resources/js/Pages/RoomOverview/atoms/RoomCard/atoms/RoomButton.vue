<script setup lang="ts">
import {computed} from "vue";

const props = defineProps<{
    max: number;
    use: number;
}>();

const emit = defineEmits<{
    (_e: 'click'): void
}>()

const isFull = computed(() => {
    return props.use >= props.max && props.max !== -1;
});
const freeSpots = computed(() => {
    return props.max - props.use;
});
</script>

<template>
  <button
    v-if="isFull"
    disabled
    class="w-full bg-gray-300 text-dark font-semibold py-2 px-4 rounded-lg cursor-not-allowed"
  >
    Kapazität erreicht
  </button>
  <button
    v-else
    class="w-full cursor-pointer bg-primary text-white font-semibold py-2 px-4 rounded-lg hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
    @click="emit('click')"
  >
    Team eintragen
    <template v-if="max !== -1">
      ({{ freeSpots }} Plätze frei)
    </template>
  </button>
</template>
