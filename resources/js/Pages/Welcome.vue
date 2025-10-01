<script setup lang="ts">
import RoomCard from '@components/RoomCard/RoomCard.vue';
const test: string = "saddsaghhgghghgh";
</script>

<template>
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-[#343A40]">Raumübersicht</h2>
        <p class="mt-1 text-gray-600">Finden Sie einen freien Raum und tragen Sie Ihr Team ein.</p>
    </div>
    <div id="room-grid" class="space-y-8">
        <!-- Standard Rooms Section -->
        <div id="standard-rooms-section">
            <h3 class="text-2xl font-semibold text-gray-700 mb-4">Standardräume (Statisch)</h3>
            <!-- Raster Layout: Responsive von 1 bis 4 Spalten -->
            <div id="standard-rooms-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                <RoomCard name="1" :max="2" :teams="['Team 1', 'Team 2']"></RoomCard>
                <RoomCard name="2" :max="5" :teams="['Team 1']"></RoomCard>
                <RoomCard name="3" :max="8" :teams="[]"></RoomCard>

            </div>
        </div>

        <!-- Custom Locations Section -->
        <div id="custom-rooms-section">
            <h3 class="text-2xl font-semibold text-gray-700 mb-4">Andere Lernorte (Statisch)</h3>
            <p class="text-gray-600 mb-4">Hier können Sie einen Ort eintragen, der nicht in der Liste enthalten ist (z.B. Mensa, Bibliothek).</p>
            <div id="custom-rooms-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                <!-- KARTE 5: ANDERER LERNORT A (Frei/Custom) -->
                <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-white flex flex-col">
                    <div class="p-5 flex-grow">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-[#343A40]">Anderer Lernort A</h3>
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full bg-[#45AABF]"></div>
                                <span class="text-sm font-medium text-[#45AABF]">Frei</span>
                            </div>
                        </div>
                        <div class="mt-2 text-gray-600 h-auto min-h-[40px] text-sm">
                            <p class="text-gray-500">Der Raum ist vollständig verfügbar.</p>
                        </div>
                    </div>
                    <div class="mt-4 p-5 pt-0">
                        <button disabled class="w-full bg-[#E77D39] text-white font-semibold py-2 px-4 rounded-lg hover:bg-[#D56C28] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#E77D39]">
                            Team eintragen (8 Plätze frei)
                        </button>
                    </div>
                </div>

                <!-- KARTE 6: ANDERER LERNORT B (Teilweise Belegt/Custom) - Geringe Einträge -->
                <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-orange-50 flex flex-col">
                    <div class="p-5 flex-grow">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-[#343A40]">Anderer Lernort B</h3>
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full bg-[#E77D39]"></div>
                                <span class="text-sm font-medium text-[#E77D39]">1/8 belegt</span>
                            </div>
                        </div>
                        <div class="mt-2 text-gray-600 h-auto text-sm">
                            <p class="font-semibold mb-1">Aktuell im Raum:</p>
                            <ul class="list-disc list-inside space-y-0.5 ml-2">
                                <li>Team 4: Library Zone 4 (bis 15:30)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-4 p-5 pt-0">
                        <button disabled class="w-full bg-[#E77D39] text-white font-semibold py-2 px-4 rounded-lg hover:bg-[#D56C28] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#E77D39]">
                            Team eintragen (7 Plätze frei)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
