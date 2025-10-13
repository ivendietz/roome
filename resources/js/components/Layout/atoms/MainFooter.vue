<script setup lang="ts">
import {Link} from "@inertiajs/vue3";

defineProps<{
    appName: string,
}>();
</script>

<template>
  <footer class="bg-white mt-8 shadow-sm">
    <div class="container mx-auto py-4 px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
      &copy; 2025 {{ appName }}. Alle Rechte vorbehalten. <br>
      <Link
        :href="'/dashboard'"
        class="text-sm text-primary/60 hover:text-primary/90 mr-2 sm:mr-4"
      >
        Dashboard Modus
      </Link>
      <Link
        :href="'/admin'"
        class="text-sm text-primary/60 hover:text-primary/90 mr-2 sm:mr-4"
      >
        Administration
      </Link>
      <a
        href="/docs"
        target="_blank"
        class="text-sm text-primary/60 hover:text-primary/90 mr-2 sm:mr-4"
      >API Dokumentation</a>
    </div>
  </footer>
</template>
