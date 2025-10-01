<script setup lang="ts">
import RoomStatus from "@components/RoomCard/atoms/RoomStatus.vue";
import RoomButton from "@components/RoomCard/atoms/RoomButton.vue";
import {computed} from "vue";

const props = defineProps<{
    name: string;
    max: number;
    teams: string[];
}>();

const isFull = computed(() => {
    return props.teams.length >= props.max;
});

const isFree = computed(() => {
    return props.teams.length <= 0;
});
</script>

<template>
    <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] flex flex-col"
    :class="[ isFull ? 'bg-red-100' : isFree ? 'bg-white' : 'bg-orange-50' ]">
        <div class="p-5 flex-grow">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-[#343A40]">{{ name }}</h3>
                <RoomStatus :max="max" :use="teams.length"></RoomStatus>
            </div>
            <div class="mt-2 text-gray-600 h-auto min-h-[40px] text-sm">
                <p v-if="isFree" class="text-gray-500">Der Raum ist vollständig verfügbar.</p>
                <template v-else>
                    <p class="font-semibold mb-1">Aktuell im Raum:</p>
                    <ul class="list-disc list-inside space-y-0.5 ml-2">
                        <li v-for="team in teams">{{ team }}</li>
                    </ul>
                </template>
            </div>
        </div>
        <div class="mt-4 p-5 pt-0">
            <RoomButton :max="max" :use="teams.length"></RoomButton>
        </div>
    </div>
</template>
