<script setup lang="ts">
import {Head} from "@inertiajs/vue3";
import MainNavbar from "@components/Layout/atoms/MainNavbar.vue";
import MainFooter from "@components/Layout/atoms/MainFooter.vue";
import Dialog from "@components/Dialog/Dialog.vue";

const appName: string = 'Roome';

defineProps<{
    pageTitel: string,
    isAdmin?: boolean,
}>();
</script>

<template>
    <Head :title="pageTitel + ' - ' + appName" />
    <MainNavbar :appName="isAdmin !== true ? appName : appName + ' Administration'" :isAdmin="isAdmin" />
    <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <slot />
    </main>
    <Dialog></Dialog>
    <MainFooter :appName="appName" />
</template>
