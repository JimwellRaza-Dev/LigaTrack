<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('Images/Components/LigaTrack-Logo-nbg.png') }}" type="image/x-icon">
    <title>Scoreboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg font-sans text-text antialiased">
    <div id="app">
        <scoreboard></scoreboard>
    </div>
</body>
</html>