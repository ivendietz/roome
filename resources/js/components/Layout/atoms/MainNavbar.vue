<script setup lang="ts">
import Logo from "@components/Logo/Logo.vue";
import {Link} from "@inertiajs/vue3";

defineProps<{
    appName: string,
    isAdmin: boolean,
}>();
</script>
<template>
  <header class="bg-white shadow-md sticky top-0 z-10">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center space-x-3">
          <!-- LOGO SVG (Grid Icon) -->
          <Link href="/">
            <Logo />
          </Link>
          <!-- ENDE LOGO SVG -->
          <h1 class="text-2xl font-bold text-primary">
            {{ appName }}
          </h1>
        </div>
        <div v-if="isAdmin">
          <Link
            :href="`/admin/room`"
            class="text-sm text-primary/60 hover:text-primary/90 mr-2 sm:mr-4"
          >
            Räume
          </Link>
          <Link
            :href="`/admin/team`"
            class="text-sm text-primary/60 hover:text-primary/90 mr-2 sm:mr-4"
          >
            Teams
          </Link>
          <Link
            :href="`/admin/logout`"
            class="text-sm text-red-600 hover:text-red-900 mr-2 sm:mr-4"
          >
            Logout
          </Link>
        </div>
        <div
          v-else
          class="hidden sm:block"
        >
          <p class="text-sm text-gray-500">
            Räume im Blick
          </p>
        </div>
      </div>
    </div>
  </header>
</template>
