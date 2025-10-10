<script lang="ts" setup>
import Layout from "@components/Layout/Layout.vue";
import RButton from "@components/inputs/RButton/RButton.vue";
import PlusIcon from "@components/icons/PlusIcon.vue";
import {formatDate} from "@/utils/formating";
import type { TeamWithRoom } from "@/types/Team";
import { router } from '@inertiajs/vue3';
import {Link} from "@inertiajs/vue3";
import {useDialog} from "@components/Dialog/useDialog";
import TeamDeleteDialog from "./TeamDeleteDialog.vue";
import ResetIcon from "@components/icons/ResetIcon.vue";
import AdminResetRoomsDialog from "@/Pages/TeamAdminList/AdminResetRoomsDialog.vue";

const { openDialog } = useDialog();

defineProps<{
    teams: TeamWithRoom[],
}>();
const deleteTeam = (team: TeamWithRoom) => {
    openDialog('Möchten Sie das Team wirklich löschen?', TeamDeleteDialog, { team: team }, false);
};

const getRoomLabel = (team: TeamWithRoom) => {
    if(team.room && team.place) {
        return `${team.room.name} (${team.place})`;
    }
    if(team.room) {
        return team.room.name;
    }
    if(team.place) {
        return team.place;
    }
    return 'Kein Raum';
}

const createRoom = () => {
    router.get('/admin/team/create');
};

const resetRoomes = () => {
    openDialog('Möchten Sie wirklich die Räume der Teams zurücksetzen?', AdminResetRoomsDialog, {}, false)
};
</script>
<template>
  <Layout
    page-titel="Teams verwalten"
    is-admin
  >
      <div
          class="max-w-4xl mx-auto mb-6 px-4 sm:px-6 lg:px-8
        flex justify-between items-center"
      >
          <div>
              <h2 class="text-3xl font-bold text-dark">
                  Teams verwalten
              </h2>
          </div>

          <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 mt-4 sm:mt-0">

              <div>
                  <RButton
                      class="w-full sm:w-auto py-2"
                      type="button"
                      color="full"
                      :icon="ResetIcon"
                      @click="resetRoomes"
                  >
                      Räume zurücksetzen
                  </RButton>
              </div>

              <div>
                  <RButton
                      class="w-full sm:w-auto py-2"
                      type="button"
                      color="primary"
                      :icon="PlusIcon"
                      @click="createRoom"
                  >
                      Team hinzufügen
                  </RButton>
              </div>
          </div>
      </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white shadow-xl rounded-xl overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-primary/10">
            <tr>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider hidden sm:table-cell"
              >
                ID
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider"
              >
                Teamname
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider hidden md:table-cell"
              >
                Raum (Ort)
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider hidden lg:table-cell"
              >
                Erstellt am
              </th>
              <th
                scope="col"
                class="px-6 py-3 text-right text-xs font-medium text-primary uppercase tracking-wider"
              >
                Aktionen
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr
              v-for="team in teams"
              :key="team.id"
              class="hover:bg-gray-50"
            >
              <td class="px-6 py-4 text-center whitespace-nowrap text-sm font-medium text-gray-900 hidden sm:table-cell">
                {{ team.id }}
              </td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                {{ team.name }}
                <div class="text-xs text-gray-500 block md:hidden">
                  Raum: {{ getRoomLabel(team) }}
                </div>
                <div class="text-xs text-gray-400 block lg:hidden md:hidden">
                  Erstellt:
                  {{ formatDate(team.created_at) }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden md:table-cell">
                {{ getRoomLabel(team) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell">
                {{ formatDate(team.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <Link
                  :href="`/admin/team/edit/${team.id}`"
                  class="text-primary/60 hover:text-primary/90 mr-2 sm:mr-4"
                >
                  Bearbeiten
                </Link>
                <button
                  class="text-red-600 cursor-pointer hover:text-red-800"
                  @click="deleteTeam(team)"
                >
                  Löschen
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </Layout>
</template>
