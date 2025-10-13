<script setup lang="ts">
import RoomCard from './atoms/RoomCard/RoomCard.vue';
import type {RoomWithTeams} from "@/types/Room";
import type {Team} from "@/types/Team";
import {computed} from "vue";
import Layout from "@components/Layout/Layout.vue";
import {useDialog} from "@components/Dialog/useDialog";
import TeamChooseDialog from "./atoms/TeamChooseDialog.vue";
import {usePoll} from "@inertiajs/vue3";

const props = defineProps<{
    dashboardModus: boolean,
    rooms: RoomWithTeams[],
    teams: Team[],
}>();

usePoll(10000);

const { openDialog } = useDialog();

const aktiveRooms = computed(() => {
    return props.rooms.filter(room => room.is_active);
})

const customPlaceRooms = computed(() => {
    return aktiveRooms.value.filter(room => room.can_set_custom_place);
});

const standardRooms = computed(() => {
    return aktiveRooms.value.filter(room => !room.can_set_custom_place);
});

const mapTeams = computed(() => {
    let options: {key: string, label: string}[];
    options = props.teams.map(team => ({ key: team.id.toString(), label: team.name }));
    options = options.sort((a, b) => a.label.localeCompare(b.label));
    return options;
})

const openChooseTeamDialog = (room: RoomWithTeams) => {
    const teamsOptions = mapTeams.value.filter(option => !room.teams.some(team => team.id.toString() === option.key));
    openDialog('Team auswählen', TeamChooseDialog, { room: room, teams:  teamsOptions, withPlace: room.can_set_custom_place}, true);
};

</script>

<template>
  <Layout page-titel="Raumübersicht">
    <div class="mb-6">
      <h2 class="text-3xl font-bold text-dark">
        Raumübersicht
      </h2>
      <p
        v-if="!dashboardModus"
        class="mt-1 text-gray-600"
      >
        Finden Sie einen freien Raum und tragen Sie Ihr Team ein.
      </p>
    </div>
    <div
      id="room-grid"
      class="space-y-8"
    >
      <!-- Standard Rooms Section -->
      <div id="standard-rooms-section">
        <h3 class="text-2xl font-semibold text-dark mb-4">
          Standardräume
        </h3>
        <!-- Raster Layout: Responsive von 1 bis 4 Spalten -->
        <div
          id="standard-rooms-grid"
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
        >
          <RoomCard
            v-for="room in standardRooms"
            :key="room.id"
            :room="room"
            :teams="room.teams ?? []"
            :show-select-button="!dashboardModus"
            @click="openChooseTeamDialog(room)"
          />
        </div>
      </div>

      <!-- Custom Locations Section -->
      <div id="custom-rooms-section">
        <h3 class="text-2xl font-semibold text-dark mb-4">
          Andere Lernort
        </h3>
        <p
          v-if="!dashboardModus"
          class="text-gray-600 mb-4"
        >
          Hier können Sie einen Ort eintragen, der nicht in der Liste enthalten ist (z.B. Mensa, Bibliothek).
        </p>
        <div
          id="custom-rooms-grid"
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
        >
          <RoomCard
            v-for="room in customPlaceRooms"
            :key="room.id"
            :room="room"
            :teams="room.teams"
            show-custom-place
            :show-select-button="!dashboardModus"
            @click="openChooseTeamDialog(room)"
          />
        </div>
      </div>
    </div>
  </Layout>
</template>

<style scoped>

</style>
