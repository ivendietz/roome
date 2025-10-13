<script setup lang="ts">
import {useDialog} from "@components/Dialog/useDialog";
import { router } from '@inertiajs/vue3';

const { closeDialog } = useDialog();

const resetRoomes = () => {
    router.delete('/admin/team/reset');
    closeDialog();
};
</script>

<template>
    <div class="p-6">
        <p class="text-sm text-gray-500">
            Möchten Sie wirklich alle Räume zurücksetzen? Diese Aktion kann nicht rückgängig gemacht werden.<br>
            Die Teams werden aus Ihren Räumen entfernt und die angegebenen Orte gelöscht.
        </p>
    </div>

    <div
        class="px-4 py-3
                flex justify-end space-x-3 sm:px-6"
    >
        <button
            type="button"
            class="mt-3 inline-flex cursor-pointer w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
            @click="closeDialog()"
        >
            Abbrechen
        </button>

        <button
            type="button"
            class="inline-flex cursor-pointer w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:w-auto"
            @click="resetRoomes"
        >
            Zurücksetzen
        </button>
    </div>
</template>

<style scoped>

</style>
