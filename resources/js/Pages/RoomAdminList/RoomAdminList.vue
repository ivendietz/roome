<script lang="ts" setup>
import Layout from "@components/Layout/Layout.vue";
import RButton from "@components/inputs/RButton/RButton.vue";
import PlusIcon from "@components/icons/PlusIcon.vue";
import {formatDate} from "@/utils/formating";
import type { Room } from "@/types/Room";
import { router } from '@inertiajs/vue3';
import {Link} from "@inertiajs/vue3";
import {useDialog} from "@components/Dialog/useDialog";
import DeleteDialog from "@/Pages/RoomAdminList/DeleteDialog.vue";

const { openDialog } = useDialog();

const props = defineProps<{
    rooms: Room[],
}>();

const openAddRoomModal = () => { console.log('Modal zum Hinzufügen eines Raumes öffnen'); };
const editRoom = (roomId: any) => { console.log(`Raum ${roomId} bearbeiten`); };
const deleteRoom = (room: Room) => {
    openDialog('Möchten Sie den Raum wirklich löschen?', DeleteDialog, { room: room });
};

const createRoom = () => {
    router.get('/admin/room/create');
};
</script>
<template>
    <Layout page-titel="Räume verwalten" isAdmin>
        <div class="max-w-4xl mx-auto mb-6 px-4 sm:px-6 lg:px-8
            flex flex-col sm:flex-row justify-between items-start sm:items-center">

            <div>
                <h2 class="text-3xl font-bold text-dark">Räume verwalten</h2>
            </div>

            <div class="mt-4 sm:mt-0">
                <RButton class="w-full sm:w-auto py-2" type="button" color="primary" :icon="PlusIcon" @click="createRoom">
                    Raum hinzufügen
                </RButton>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-xl overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-primary/10">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider hidden sm:table-cell">
                            ID
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider">
                            Raumname
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider hidden md:table-cell">
                            Kapazität
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-primary uppercase tracking-wider hidden lg:table-cell">
                            Erstellt am
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-primary uppercase tracking-wider">
                            Aktionen
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">

                    <tr v-for="room in rooms" :key="room.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-center whitespace-nowrap text-sm font-medium text-gray-900 hidden sm:table-cell">
                            {{room.id}}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{room.name}}
                            <div class="text-xs text-gray-500 block md:hidden">Kapazität: {{room.max_capacity}}</div>
                            <div class="text-xs text-gray-400 block lg:hidden md:hidden">Erstellt:
                                {{ formatDate(room.created_at) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden md:table-cell">
                            {{room.max_capacity}} Teams
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell">{{ formatDate(room.created_at) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <Link :href="`/admin/room/edit/${room.id}`" class="text-primary/60 hover:text-primary/90 mr-2 sm:mr-4">Bearbeiten</Link>
                            <button @click="deleteRoom(room)" class="text-red-600 cursor-pointer hover:text-red-800">Löschen</button>
                        </td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </Layout>
</template>
