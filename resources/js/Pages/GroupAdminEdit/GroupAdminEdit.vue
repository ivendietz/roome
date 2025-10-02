<script setup lang="ts">
import type { Room } from "@/types/Room";
import { computed } from "vue";
import Layout from "@components/Layout/Layout.vue";
import { useDialog } from "@components/Dialog/useDialog";
import { useForm } from "@inertiajs/vue3";
import TestDialog from "@/Pages/GroupOverview/atoms/TestDialog.vue";

const { openDialog } = useDialog();

const props = defineProps<{
    dashboardModus: boolean,
    room: Room,
}>();

const form = useForm({
    name: props.room.name
});

const updateRoom = () => {
    form.put(`/api/v1/room/${props.room.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            openDialog("Raum erfolgreich aktualisiert", TestDialog);
        },
    });
};
</script>

<template>
    <Layout page-titel="Raumübersicht" isAdmin>
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-[#343A40]">Raumübersicht</h2>
            <p v-if="!dashboardModus" class="mt-1 text-gray-600">
                Finden Sie einen freien Raum und tragen Sie Ihr Team ein.
            </p>
        </div>
        {{ room.name }}
        <form @submit.prevent="updateRoom">
            <div v-if="form.isDirty">There are unsaved form changes.</div>
            <input type="text" v-model="form.name">
            <button type="submit">Update Room</button>
        </form>
    </Layout>
</template>
