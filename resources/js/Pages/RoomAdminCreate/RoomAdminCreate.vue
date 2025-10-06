<script setup lang="ts">
import RButton from "@components/inputs/RButton/RButton.vue";
import Layout from "@components/Layout/Layout.vue";
import RSwitch from "@components/inputs/RSwitch/RSwitch.vue";
import RInput from "@components/inputs/RInput/RInput.vue";
import { useDialog } from "@components/Dialog/useDialog";
import { useForm } from "@inertiajs/vue3";
import TestDialog from "@/Pages/RoomOverview/atoms/TestDialog.vue";
import PlusIcon from "@components/icons/PlusIcon.vue";

const { openDialog } = useDialog();

const form = useForm({
    name: '',
    max_capacity: '',
    is_active: true,
    can_set_custom_place: false,
});

const updateRoom = () => {
    form.post(`/admin/room/create`, {
        preserveScroll: true,
        preserveState: true,
        only: ['room'],
        onSuccess: () => {
            openDialog("Raum erfolgreich aktualisiert", TestDialog);
        },
    });
};
</script>

<template>
    <Layout page-titel="Raum bearbeiten" isAdmin>
        <div class="mb-6 max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-dark">Raum erstellen</h2>
            <p class="mt-1 text-gray-600">Erstellen Sie die Details für einen neue Raum.</p>
        </div>
        <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10 max-w-2xl mx-auto">
            <form class="space-y-6" @submit.prevent="updateRoom">
                <RInput v-model="form.name" label="Raumname" />
                <RInput v-model="form.max_capacity" type="number" label="Maximale Team Kapazität" />

                <div class="border-t border-b border-gray-100">
                    <RSwitch v-model="form.is_active" color="primary">Raum ist aktiv (Buchbar)</RSwitch>
                    <RSwitch v-model="form.can_set_custom_place" color="primary">Benutzerdefinierte Lehrorte können angegeben werden</RSwitch>
                </div>

                <div class="pt-6">
                    <RButton type="submit" color="primary" :icon="PlusIcon">
                        Raum erstellen
                    </RButton>
                </div>
            </form>
        </div>
    </Layout>
</template>
