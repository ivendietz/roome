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
                <h1 class="text-2xl font-bold text-[#E77D39]">{{ config('app.name') }}</h1>
            </div>
            <div class="hidden sm:block">
                <p class="text-sm text-gray-500">Räume im Blick</p>
            </div>
        </div>
    </div>
</header>
