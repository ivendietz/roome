<script setup lang="ts">
import RoomCard from '@components/RoomCard/RoomCard.vue';
import type { Room } from "@/types/Room";
import type { Team } from "@/types/Team";
import {computed, ref} from "vue";
import Layout from "@components/Layout/Layout.vue";
import {useDialog} from "@components/Dialog/useDialog";
import TestDialog from "@/Pages/GroupOverview/atoms/TestDialog.vue";

defineProps<{
    dashboardModus: boolean,
}>();

const { openDialog } = useDialog();

const rooms = ref<Room[]>([
    {name:'Raum 1', max_capacity: 3, id: 1, can_set_custom_place:false, created_at:'', is_active: true, updated_at: ''},
    {name:'Anderer Lernort A', max_capacity: -1, id: 2, can_set_custom_place:true, created_at:'', is_active: true, updated_at: ''},
    {name:'Raum 3', max_capacity: 2, id: 3, can_set_custom_place:false, created_at:'', is_active: true, updated_at: ''}
]);

const aktiveRooms = computed(() => {
    return rooms.value.filter(room => room.is_active);
})

const customPlaceRooms = computed(() => {
    return aktiveRooms.value.filter(room => room.can_set_custom_place);
});

const standardRooms = computed(() => {
    return aktiveRooms.value.filter(room => !room.can_set_custom_place);
});

</script>

<template>
    <Layout page-titel="Raumübersicht">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-[#343A40]">Raumübersicht</h2>
            <p v-if="!dashboardModus" class="mt-1 text-gray-600">Finden Sie einen freien Raum und tragen Sie Ihr Team ein.</p>
        </div>
        <div id="room-grid" class="space-y-8">
            <!-- Standard Rooms Section -->
            <div id="standard-rooms-section">
                <h3 class="text-2xl font-semibold text-gray-700 mb-4">Standardräume</h3>
                <!-- Raster Layout: Responsive von 1 bis 4 Spalten -->
                <div id="standard-rooms-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                    <RoomCard v-for="room in standardRooms" :room="room" :teams="[{
                    name: 'Team 1', place: 'Room 1', id: 1, created_at: '', updated_at: ''
                }]" :showSelectButton="!dashboardModus" @click="openDialog('Test ' + room.name, TestDialog, false)" />

                </div>
            </div>

            <!-- Custom Locations Section -->
            <div id="custom-rooms-section">
                <h3 class="text-2xl font-semibold text-gray-700 mb-4">Andere Lernorte</h3>
                <p v-if="!dashboardModus" class="text-gray-600 mb-4">Hier können Sie einen Ort eintragen, der nicht in der Liste enthalten ist (z.B. Mensa, Bibliothek).</p>
                <div id="custom-rooms-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                    <RoomCard v-for="room in customPlaceRooms" :room="room" :teams="[{
                    name: 'Team 1', place: 'Room 1', id: 1, created_at: '', updated_at: ''
                }]" showCustomPlace :showSelectButton="!dashboardModus" />

                </div>
            </div>
        </div>
    </Layout>
</template>

<style scoped>

</style>
