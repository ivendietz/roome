<script setup lang="ts">
import {useDialog} from "@components/Dialog/useDialog";
import RSelect from "@components/inputs/RSelect/RSelect.vue";
import {useForm} from "@inertiajs/vue3";
import RInput from "@components/inputs/RInput/RInput.vue";
import ErrorAlert from "@components/ErrorAlert/ErrorAlert.vue";

const { closeDialog, dialogProps } = useDialog();


const form = useForm({
    room_id: dialogProps.value.room.id,
    team_id: 0,
    place: '',
});

const updateTeam = () => {
    form.put('/update', {
        onSuccess: () => closeDialog()
    });
};
</script>

<template>
    <div class="p-6">
        <p class="text-sm text-gray-500 text-center">
            Bitte wählen Sie Ihr Team aus, um es in den Raum <b>{{ dialogProps.room.name }}</b> einzutragen.
        </p>
        <ErrorAlert :form="form" />
        <RSelect v-model="form.team_id" class="mt-3" label="Teams" placeholder="Bitte ein Team wählen" :options="dialogProps.teams" />
        <RInput v-if="dialogProps.withPlace" class="mt-3" v-model="form.place" label="Ort"/>
    </div>
    <div class="px-4 py-3
                flex justify-end space-x-3 sm:px-6">

        <button type="button"
                class="mt-3 inline-flex cursor-pointer w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                @click="closeDialog()"
        >
            Abbrechen
        </button>

        <button type="button"
                class="inline-flex cursor-pointer w-full justify-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary/80 sm:w-auto"
                @click="updateTeam();"
        >
            Speichern
        </button>
    </div>
</template>

<style scoped>

</style>
