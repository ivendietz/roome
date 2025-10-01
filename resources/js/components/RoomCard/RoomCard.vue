<script setup lang="ts">
import RoomStatus from "@components/RoomCard/atoms/RoomStatus.vue";

const props = defineProps<{
    name: string;
    max: number;
    teams: string[];
}>();
</script>

<template>
    <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-white flex flex-col">
        <div class="p-5 flex-grow">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-[#343A40]">{{ name }}</h3>
                <RoomStatus :max="max" :use="teams.length"></RoomStatus>
            </div>
            <div class="mt-2 text-gray-600 h-auto min-h-[40px] text-sm">
                <p class="text-gray-500">Der Raum ist vollständig verfügbar.</p>
            </div>
        </div>
        <div class="mt-4 p-5 pt-0">
            <button disabled class="w-full bg-[#E77D39] text-white font-semibold py-2 px-4 rounded-lg hover:bg-[#D56C28] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#E77D39]">
                Team eintragen ({{max - teams.length}} Plätze frei)
            </button>
        </div>
    </div>
</template>
