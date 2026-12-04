<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg font-sans text-text antialiased">
    <div id="app">

        <left-navigation
        active-page="Dashboard"
        ></left-navigation>

        <main class="min-h-screen px-4 pt-6 pb-[calc(5.5rem+env(safe-area-inset-bottom))] md:ml-62 md:p-8">
        </main>

        <bottom-navigation
        active-page="Dashboard"
        ></bottom-navigation>

    </div>
</body>
</html>