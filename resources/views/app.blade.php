<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Raumplaner</title>
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @inertiaHead
</head>
<body class="antialiased bg-[#F9F9F9] text-[#343A40]">
<div  class="min-h-screen flex flex-col">
    <x-navbar></x-navbar>
    <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @inertia
    </main>
    <x-footer></x-footer>
</div>
</body>
</html>
