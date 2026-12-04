<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('Images/Components/LigaTrack-Logo-nbg.png') }}" type="image/x-icon">
    <title>Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg font-sans text-text antialiased">
    <div id="app">

        <management-left-navigation
            active-page="Home"
            logo="{{ asset('Images/Components/LigaTrack-Logo.jpg') }}"
        ></management-left-navigation>

        <main class="flex min-h-screen flex-col gap-6 px-4 pt-6 pb-[calc(5.5rem+env(safe-area-inset-bottom))] md:ml-62 md:p-8">
            <div class="flex w-full flex-col pb-3">
                <span class="text-xl font-bold">Management</span>
                <span class="text-xs text-muted">Here’s what’s happening across your leagues today.</span>
            </div>

            <home-dashboard></home-dashboard>
        </main>

        <management-bottom-navigation
            active-page="Home"
        ></management-bottom-navigation>

    </div>
</body>
</html>