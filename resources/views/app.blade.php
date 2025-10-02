<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @inertiaHead
</head>
<body class="antialiased bg-[#F9F9F9] text-[#343A40]">
<div  class="min-h-screen flex flex-col">
    @inertia
</div>
</body>
</html>
