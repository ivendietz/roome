<script setup lang="ts">
import RButton from "@components/inputs/RButton/RButton.vue";
import Layout from "@components/Layout/Layout.vue";
import RInput from "@components/inputs/RInput/RInput.vue";
import {useDialog} from "@components/Dialog/useDialog";
import {useForm} from "@inertiajs/vue3";
import PlusIcon from "@components/icons/PlusIcon.vue";
import ErrorAlert from "@components/ErrorAlert/ErrorAlert.vue";

const { openSuccessDialog } = useDialog();

const form = useForm({
    name: '',
});

const updateTeam = () => {
    form.post(`/admin/team/create`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            openSuccessDialog("Das Team wurde erfolgreich erstelltt.");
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
        Team erstellen
      </h2>
      <p class="mt-1 text-gray-600">
        Erstellen Sie die Details für einen neues Team.
      </p>
    </div>
    <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10 max-w-2xl mx-auto">
      <ErrorAlert :form="form" />
      <form
        class="space-y-6"
        @submit.prevent="updateTeam"
      >
        <RInput
          v-model="form.name"
          label="Teamname"
        />

        <div class="pt-6">
          <RButton
            type="submit"
            color="primary"
            :icon="PlusIcon"
          >
            Team erstellen
          </RButton>
        </div>
      </form>
    </div>
  </Layout>
</template>
