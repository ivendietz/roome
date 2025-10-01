<script setup lang="ts">
const test: string = "saddsaghhgghghgh";
</script>

<template>
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <header class="mb-8 md:mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight">
                Raumplaner Dashboard
            </h1>
            <p class="text-lg text-slate-600 mt-2">
                Übersicht der zugewiesenen Teams pro Raum (inkl. Team Backlog). Gesperrte Räume sind rot umrandet und gedämpft.
            </p>
        </header>

        <!-- Responsives Raum-Grid (Simulierte Tabelle) -->
        <main id="room-grid" class="grid gap-6
                                    grid-cols-1       /* Mobile */
                                    sm:grid-cols-2    /* Tablet */
                                    lg:grid-cols-3    /* Desktop */
                                    xl:grid-cols-4    /* Large Desktop */
                                    ">
            <div id="room-${room.id}" class="room-card p-4 rounded-xl shadow-lg
                    flex flex-col min-h-[300px] transition-all hover:shadow-xl ${backlogClass} border ${blockedClass}">

                <!-- Raum Titel (Raum Nummer) -->
                <h3 class="text-xl font-extrabold ${titleColor} border-b border-current/30 pb-2 mb-4 flex items-center">
                    ${room.name} ${blockedIcon}
                </h3>

                <!-- Platz für die Team Cards (Drop Zone) -->
                <div class="card-container flex-grow overflow-y-auto pr-2">
                    <!-- Hinweis, wenn der Raum leer ist -->
                    ${room.teams.length === 0 ? `
                    <div class="text-slate-400 text-center py-8 text-sm italic">
                        ${isBlocked ? 'Raum ist gesperrt.' : room.isBacklog ? 'Keine Teams im Backlog.' : 'Hier können Team Cards platziert werden.'}
                    </div>
                    ` : teamCardsHtml}
                </div>
            </div>
        </main>

        <!-- Footer / Hinweis -->
        <footer class="mt-16 text-center text-sm text-slate-500">
            <p>Design inspiriert durch Kanban-Boards. Optimiert für alle Bildschirmgrößen (voll responsiv).</p>
        </footer>
    </div>
</template>

<style scoped>

</style>
