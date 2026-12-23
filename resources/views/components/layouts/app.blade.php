@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-cream-50 text-navy-900">
    <x-navbar />

    <main class="mx-auto w-full flex-1 px-4 py-8 md:px-8 md:py-12 lg:max-w-6xl">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
