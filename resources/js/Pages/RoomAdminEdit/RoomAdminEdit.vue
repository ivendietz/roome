<script setup lang="ts">
import RButton from "@components/inputs/RButton/RButton.vue";
import SubmitIcon from "@components/icons/SubmitIcon.vue";
import type { Room } from "@/types/Room";
import Layout from "@components/Layout/Layout.vue";
import RSwitch from "@components/inputs/RSwitch/RSwitch.vue";
import RInput from "@components/inputs/RInput/RInput.vue";
import MetaDataInfo from "@components/MetaDataInfo/MetaDataInfo.vue";
import {formatDateAndTime} from "@/utils/formating";
import {useDialog} from "@components/Dialog/useDialog";
import {useForm} from "@inertiajs/vue3";
import ErrorAlert from "@components/ErrorAlert/ErrorAlert.vue";

const { openSuccessDialog } = useDialog();

const props = defineProps<{
    room: Room;
}>();
const form = useForm({
    name: props.room.name,
    max_capacity: props.room.max_capacity,
    is_active: props.room.is_active,
    can_set_custom_place: props.room.can_set_custom_place,
});

const updateRoom = () => {
    form.put(`/admin/room/edit/${props.room.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            openSuccessDialog("Das Raum wurde erfolgreich aktualisiert.");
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
        Raum bearbeiten
      </h2>
      <p class="mt-1 text-gray-600">
        Aktualisieren Sie die Details für <b>{{ form.name }}</b>.
      </p>
    </div>
    <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10 max-w-2xl mx-auto">
      <ErrorAlert :form="form" />
      <form
        class="space-y-6"
        @submit.prevent="updateRoom"
      >
        <div v-if="form.isDirty">
          Es gibt ungespeicherte änderungen.
        </div>
        <div class="py-2 border-t border-b border-gray-100">
          <MetaDataInfo
            label="Raum ID"
            :value="room.id.toString()"
          />
          <MetaDataInfo
            label="Erstellt am"
            :value="formatDateAndTime(room.created_at)"
          />
          <MetaDataInfo
            label="Zuletzt aktualisiert"
            :value="formatDateAndTime(room.updated_at)"
          />
        </div>

        <RInput
          v-model="form.name"
          label="Raumname"
        />
        <RInput
          v-model="form.max_capacity"
          type="number"
          label="Maximale Team Kapazität"
        />

        <div class="border-t border-b border-gray-100">
          <RSwitch
            v-model="form.is_active"
            color="primary"
          >
            Raum ist aktiv (Buchbar)
          </RSwitch>
          <RSwitch
            v-model="form.can_set_custom_place"
            color="primary"
          >
            Benutzerdefinierte Lehrorte können angegeben werden
          </RSwitch>
        </div>

        <div class="pt-6">
          <RButton
            type="submit"
            color="primary"
            :icon="SubmitIcon"
          >
            Raum aktualisieren
          </RButton>
        </div>
      </form>
    </div>
  </Layout>
</template>
