<script setup lang="ts">
import type {InertiaForm} from "@inertiajs/vue3";
import Alert from "@components/Alert/Alert.vue";

const props = defineProps<{
    form: InertiaForm<any>,
}>();

const errorMessages = (): string[] => {
    return Object.values(props.form.errors).flat() as string[];
};
</script>

<template>
  <Alert
    v-if="Object.keys(form.errors).length > 0"
    color="red"
    label="Fehler"
  >
    <template v-if="Object.keys(form.errors).length === 1">
      <p>{{ errorMessages()[0] }}</p>
    </template>
    <ul
      v-else
      class="list-disc list-inside"
    >
      <li
        v-for="(message, index) in errorMessages()"
        :key="index"
      >
        {{ message }}
      </li>
    </ul>
  </Alert>
</template>
