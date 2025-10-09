<script setup lang="ts">
import RButton from "@components/inputs/RButton/RButton.vue";
import SubmitIcon from "@components/icons/SubmitIcon.vue";
import type {Team} from "@/types/Team";
import Layout from "@components/Layout/Layout.vue";
import RInput from "@components/inputs/RInput/RInput.vue";
import MetaDataInfo from "@components/MetaDataInfo/MetaDataInfo.vue";
import {formatDateAndTime} from "@/utils/formating";
import {useDialog} from "@components/Dialog/useDialog";
import {useForm} from "@inertiajs/vue3";
import ErrorAlert from "@components/ErrorAlert/ErrorAlert.vue";

const { openSuccessDialog } = useDialog();

const props = defineProps<{
    team: Team;
}>();
const form = useForm({
    name: props.team.name,
});

const updateTeam = () => {
    form.put(`/admin/team/edit/${props.team.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            openSuccessDialog("Das Team wurde erfolgreich aktualisiert.");
        },
    });
};
</script>

<template>
  <Layout
    page-titel="Raum bearbeiten"
    is-admin
  >
    <div class="mb-6 max-w-2xl mx-auto">
      <h2 class="text-3xl font-bold text-dark">
        Team bearbeiten
      </h2>
      <p class="mt-1 text-gray-600">
        Aktualisieren Sie die Details für <b>{{ form.name }}</b>.
      </p>
    </div>
    <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10 max-w-2xl mx-auto">
      <ErrorAlert :form="form" />
      <form
        class="space-y-6"
        @submit.prevent="updateTeam"
      >
        <div v-if="form.isDirty">
          Es gibt ungespeicherte änderungen.
        </div>
        <div class="py-2 border-t border-b border-gray-100">
          <MetaDataInfo
            label="Team ID"
            :value="team.id.toString()"
          />
          <MetaDataInfo
            label="Erstellt am"
            :value="formatDateAndTime(team.created_at)"
          />
          <MetaDataInfo
            label="Zuletzt aktualisiert"
            :value="formatDateAndTime(team.updated_at)"
          />
          <MetaDataInfo
            label="Ort"
            :value="team.place ?? 'Keine Ort angegeben'"
          />
        </div>

        <RInput
          v-model="form.name"
          label="Raumname"
        />

        <div class="pt-6">
          <RButton
            type="submit"
            color="primary"
            :icon="SubmitIcon"
          >
            Team aktualisieren
          </RButton>
        </div>
      </form>
    </div>
  </Layout>
</template>
