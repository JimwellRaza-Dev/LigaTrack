<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Users</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg font-sans text-text antialiased">
    <div id="app">

        <left-navigation
        active-page="Users"
        ></left-navigation>

        <main class="flex min-h-screen flex-col gap-6 px-4 pt-6 pb-[calc(5.5rem+env(safe-area-inset-bottom))] md:ml-62 md:p-8">

            <create-account
            
            ></create-account>

            <users
            
            ></users>


        </main>

        <bottom-navigation
        active-page="Users"
        ></bottom-navigation>

    </div>
</body>
</html>