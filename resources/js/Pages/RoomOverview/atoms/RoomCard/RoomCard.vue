<script setup lang="ts">
import type { Room } from "@/types/Room";
import type { Team } from "@/types/Team";
import RoomStatus from "@/Pages/RoomOverview/atoms/RoomCard/atoms/RoomStatus.vue";
import RoomButton from "@/Pages/RoomOverview/atoms/RoomCard/atoms/RoomButton.vue";
import {computed} from "vue";

const props = defineProps<{
    room: Room;
    teams: Team[];
    showCustomPlace?: boolean;
    showSelectButton: boolean;
}>();

const emit = defineEmits<{
    (_e: 'click'): void
}>()

const isFull = computed(() => {
    return props.teams.length >= props.room.max_capacity && props.room.max_capacity !== -1;
});

const isFree = computed(() => {
    return props.teams.length <= 0;
});
</script>

<template>
  <div
    class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] flex flex-col"
    :class="[ isFull ? 'bg-red-100' : 'bg-white' ]"
  >
    <div class="p-5 flex-grow">
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-bold text-[#343A40]">
          {{ room.name }}
        </h3>
        <RoomStatus
          :max="room.max_capacity"
          :use="teams.length ?? 0"
        />
      </div>
      <div class="mt-2 text-gray-600 h-auto min-h-[40px] text-sm">
        <p
          v-if="isFree"
          class="text-gray-500"
        >
          Der Raum ist vollständig verfügbar.
        </p>
        <template v-else>
          <p class="font-semibold mb-1">
            Aktuell im Raum:
          </p>
          <ul class="list-disc list-inside space-y-0.5 ml-2">
            <li
              v-for="team in teams"
              :key="team.id"
            >
              {{ team.name }}{{ showCustomPlace ? ': ' + team.place : '' }}
            </li>
          </ul>
        </template>
      </div>
    </div>
    <div
      v-if="showSelectButton"
      class="mt-4 p-5 pt-0"
    >
      <RoomButton
        :max="room.max_capacity"
        :use="teams.length ?? 0"
        @click="emit('click')"
      />
    </div>
  </div>
</template>
