<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raumplaner Dashboard</title>
    <!-- Inter Font and Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Configure the Inter font for a professional look */
        :root {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar styling for the room content areas */
        .card-container::-webkit-scrollbar {
            width: 8px;
        }
        .card-container::-webkit-scrollbar-thumb {
            background-color: #cbd5e1; /* slate-300 */
            border-radius: 9999px;
        }
        .card-container::-webkit-scrollbar-track {
            background-color: #f1f5f9; /* slate-100 */
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#4f46e5',
                        'primary-light': '#6366f1',
                        'secondary': '#10b981',
                        'backlog': '#f97316', /* orange-600 */
                        'backlog-light': '#fdb771', /* orange-300 */
                    },
                }
            }
        }

        // --- Mock Data für die Räume (inkl. Backlog) ---
        const rooms = [
            {
                id: 'backlog',
                name: 'Team Backlog',
                teams: [
                    { id: 'teamC', name: 'Sales & Marketing', color: 'primary' },
                    { id: 'teamD', name: 'HR/Recruiting', color: 'secondary' },
                    { id: 'teamE', name: 'IT-Support', color: 'primary' },
                ],
                isBacklog: true,
                isBlocked: false // Hinzugefügt
            },
            { id: 101, name: 'Raum 101 (Projekt Alpha)', teams: [{ id: 'teamA', name: 'Dev-Team R.O.O.M.E.', color: 'primary' }], isBlocked: false },
            { id: 102, name: 'Raum 102 (Meeting)', teams: [{ id: 'teamB', name: 'UX/Design Unit', color: 'secondary' }], isBlocked: false },

            // Raum 103 ist jetzt gesperrt
            { id: 103, name: 'Raum 103 (Quiet Zone)', teams: [], isBlocked: true },

            { id: 201, name: 'Raum 201 (Server)', teams: [], isBlocked: false },
            { id: 202, name: 'Raum 202 (Küche)', teams: [], isBlocked: false },
            { id: 203, name: 'Raum 203 (Office B)', teams: [], isBlocked: false },
        ];

        // --- JavaScript für die Darstellung ---
        document.addEventListener('DOMContentLoaded', () => {
            const roomGrid = document.getElementById('room-grid');
            roomGrid.innerHTML = rooms.map(room => createRoomCard(room)).join('');
        });

        function createTeamCard(team) {
            // Tailwind classes for the team card
            const bgColor = team.color === 'primary' ? 'bg-primary/90' : 'bg-secondary/90';
            const shadowColor = team.color === 'primary' ? 'shadow-primary-light/50' : 'shadow-secondary/50';

            return `
                <div id="team-${team.id}" class="team-card p-3 mb-3 text-white rounded-lg cursor-grab
                    ${bgColor} shadow-lg ${shadowColor} transition-transform transform hover:scale-[1.02] active:scale-95"
                    draggable="true">
                    <div class="font-bold text-sm leading-tight">${team.name}</div>
                    <div class="text-xs opacity-80 mt-1">Status: Planung</div>
                </div>
            `;
        }

        function createRoomCard(room) {
            const teamCardsHtml = room.teams.map(createTeamCard).join('');

            // Spezielle Styles für das Backlog
            const backlogClass = room.isBacklog ? 'border-backlog-light bg-backlog-light/10' : 'border-slate-200 bg-white';
            const titleColor = room.isBacklog ? 'text-backlog' : 'text-slate-800';

            // Spezielle Styles für gesperrte Räume
            const isBlocked = room.isBlocked;
            const blockedClass = isBlocked ? 'opacity-70 border-red-400 bg-red-50/50' : '';

            // SVG für das Schloss-Icon
            const blockedIcon = isBlocked ? `
                <span class="inline-flex items-center ml-2 text-red-600 align-middle">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
            ` : '';

            return `
                <!-- Room Card (Tabelle/Zelle im Grid) -->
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
            `;
        }
    </script>
</head>
<body class="bg-slate-50 min-h-screen p-4 md:p-8">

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
        <!-- Die Raumkarten werden hier per JavaScript eingefügt -->
    </main>

    <!-- Footer / Hinweis -->
    <footer class="mt-16 text-center text-sm text-slate-500">
        <p>Design inspiriert durch Kanban-Boards. Optimiert für alle Bildschirmgrößen (voll responsiv).</p>
    </footer>
</div>

</body>
</html>
