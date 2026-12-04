<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('Images/Components/LigaTrack-Logo-nbg.png') }}" type="image/x-icon">
    <title>Matches</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg font-sans text-text antialiased">
    <div id="app">

        <management-left-navigation
            active-page="Leagues"
            logo="{{ asset('Images/Components/LigaTrack-Logo.jpg') }}"
        ></management-left-navigation>

        <main class="flex min-h-screen flex-col gap-6 px-4 pt-3 pb-[calc(5.5rem+env(safe-area-inset-bottom))] md:ml-62 md:p-4">

            <division-details
                division-id="{{ $division->id}}"
                division-type="{{ $division->division_type}}"
                league-id="{{ $league->id }}"
                league-name="{{ $league->league_name }}"
                back-url="{{ url('/leagues') }}"
                :teams='@json($teams)'
                :players='@json($players)'
                :matches='@json($matches)'
            ></division-details>

        </main>

        <management-bottom-navigation
            active-page="Leagues"
        ></management-bottom-navigation>

    </div>
</body>
</html>