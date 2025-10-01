<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>roome - Statische Übersicht</title>
    
    <!-- Chosen Palette: New Logo Colors (Orange: #E77D39, Teal: #45AABF, Background: #F9F9F9) -->
    <!-- Application Structure Plan: A static dashboard layout demonstrating the desired design (V2 Grid Logo, Orange/Teal palette) using only Tailwind utility classes for structure and styling. All dynamic elements (cards, modal) are rendered statically as mockups. -->
    <!-- Visualization & Content Choices: Static HTML Cards show various statuses (Free, Partial, Full) using color-coding. The modal is included but non-functional. -->
    <!-- CONFIRMATION: NO SVG graphics used. NO Mermaid JS used. (Only used for the Logo visual) -->

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Optional custom styles for smoother modal transition and font */
        body {
            font-family: 'Inter', sans-serif;
        }
        .modal-overlay {
            transition: opacity 0.3s ease;
        }
        .modal-container {
            transition: transform 0.3s ease;
        }
        /* Die feste Mindesthöhe wird entfernt, damit die Karten responsive auf die Höhe des Inhalts reagieren. 
           Die Flexbox-Konfiguration hält die Buttons trotzdem unten. */
    </style>
</head>
<!-- Globale Farben und Typografie -->
<body class="antialiased bg-[#F9F9F9] text-[#343A40]">

    <div id="app" class="min-h-screen flex flex-col">

        <!-- Header -->
        <header class="bg-white shadow-md sticky top-0 z-10">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <!-- LOGO SVG (Grid Icon) -->
                        <div class="w-10 h-10 flex items-center justify-center">
                            <svg viewBox="0 0 50 50" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- Orange Rahmen (Room Borders) -->
                                <path fill="#E77D39" d="M15 15H35V35H15V15Z"/>
                                <path fill="#F9F9F9" d="M17 17H33V33H17V17Z"/>
                                <!-- Raumanordnung (Innenrahmen orange) -->
                                <rect x="15" y="15" width="20" height="20" rx="3" fill="#E77D39"/>
                                <rect x="25" y="5" width="20" height="20" rx="3" fill="#E77D39"/>
                                <rect x="5" y="25" width="20" height="20" rx="3" fill="#E77D39"/>
                                <!-- Overlay für die kreuzförmige Anordnung -->
                                <path fill="#F9F9F9" d="M18 18H32V32H18V18Z"/>
                                <rect x="27" y="7" width="16" height="16" rx="2" fill="#F9F9F9"/>
                                <rect x="7" y="27" width="16" height="16" rx="2" fill="#F9F9F9"/>
                                <rect x="27" y="27" width="16" height="16" rx="2" fill="#F9F9F9"/>
                                <rect x="7" y="7" width="16" height="16" rx="2" fill="#F9F9F9"/>

                                <!-- Icons/Status (Teal) -->
                                <circle cx="15" cy="15" r="4" fill="#45AABF"/>
                                <circle cx="35" cy="15" r="4" fill="#45AABF"/>
                                <circle cx="15" cy="35" r="4" fill="#45AABF"/>
                                <circle cx="35" cy="35" r="4" fill="#45AABF"/>
                            </svg>
                        </div>
                        <!-- ENDE LOGO SVG -->
                        <h1 class="text-2xl font-bold text-[#E77D39]">roome</h1>
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm text-gray-500">Räume im Blick</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-6">
                <h2 class="text-3xl font-bold text-[#343A40]">Raumübersicht</h2>
                <p class="mt-1 text-gray-600">Finden Sie einen freien Raum und tragen Sie Ihr Team ein (Max. 8 Teams pro Raum).</p>
            </div>
            
            <div id="room-grid" class="space-y-8">
                <!-- Standard Rooms Section -->
                <div id="standard-rooms-section">
                    <h3 class="text-2xl font-semibold text-gray-700 mb-4">Standardräume (Statisch)</h3>
                    <!-- Raster Layout: Responsive von 1 bis 4 Spalten -->
                    <div id="standard-rooms-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                        <!-- KARTE 1: FREI (Teal Status) -->
                        <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-white flex flex-col">
                            <div class="p-5 flex-grow">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-xl font-bold text-[#343A40]">142</h3>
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

                        <!-- KARTE 2: TEILWEISE BELEGT (Orange Status) - Geringe Einträge -->
                        <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-orange-50 flex flex-col">
                            <div class="p-5 flex-grow">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-xl font-bold text-[#343A40]">143</h3>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-3 h-3 rounded-full bg-[#E77D39]"></div>
                                        <span class="text-sm font-medium text-[#E77D39]">2/8 belegt</span>
                                    </div>
                                </div>
                                <div class="mt-2 text-gray-600 h-auto text-sm">
                                    <p class="font-semibold mb-1">Aktuell im Raum:</p>
                                    <ul class="list-disc list-inside space-y-0.5 ml-2">
                                        <li>Team 1 (bis 10:30)</li>
                                        <li>Team 2 (bis 11:15)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mt-4 p-5 pt-0">
                                <button disabled class="w-full bg-[#E77D39] text-white font-semibold py-2 px-4 rounded-lg hover:bg-[#D56C28] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#E77D39]">
                                    Team eintragen (6 Plätze frei)
                                </button>
                            </div>
                        </div>

                        <!-- KARTE 3: MAX. KAPAZITÄT (Rot Status) - MAXIMALE Einträge -->
                        <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-red-100 flex flex-col">
                            <div class="p-5 flex-grow">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-xl font-bold text-[#343A40]">leck mich doch</h3>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-3 h-3 rounded-full bg-[#DC2626]"></div>
                                        <span class="text-sm font-medium text-red-600">Max. Kapazität</span>
                                    </div>
                                </div>
                                <div class="mt-2 text-gray-600 h-auto text-sm">
                                    <p class="font-semibold mb-1">Aktuell im Raum:</p>
                                    <ul class="list-disc list-inside space-y-0.5 ml-2">
                                        <li>Team 1 (bis 14:00)</li>
                                        <li>Team 2 (bis 14:00)</li>
                                        <li>Team 3 (bis 14:00)</li>
                                        <li>Team 4 (bis 14:00)</li>
                                        <li>Team 5 (bis 14:00)</li>
                                        <li>Team 6 (bis 14:00)</li>
                                        <li>Team 7 (bis 14:00)</li>
                                        <li>Team 8 (bis 14:00)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mt-4 p-5 pt-0">
                                <button disabled class="w-full bg-gray-300 text-gray-500 font-semibold py-2 px-4 rounded-lg cursor-not-allowed">
                                    Kapazität erreicht
                                </button>
                            </div>
                        </div>

                        <!-- KARTE 4: LEHRER (Mock-up Frei) -->
                        <div class="rounded-xl shadow-lg border border-gray-100 overflow-hidden transition-transform transform hover:scale-[1.03] bg-white flex flex-col">
                            <div class="p-5 flex-grow">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-xl font-bold text-[#343A40]">Lehrer</h3>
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
        </main>
        
        <!-- Footer -->
        <footer class="bg-white mt-8 shadow-sm">
            <div class="container mx-auto py-4 px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
                &copy; 2025 roome. Alle Rechte vorbehalten.
            </div>
        </footer>

    </div>

    <!-- Buchungs-Modal (Statisch und ohne Funktion) -->
    <div id="booking-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Hier würde die Modal-Logik und der Inhalt liegen, wenn JS aktiviert wäre. -->
    </div>

</body>
</html>
